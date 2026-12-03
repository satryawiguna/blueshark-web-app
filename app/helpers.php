<?php

use App\Models\Order;
use App\Models\User;
use Gotenberg\Gotenberg;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

if (!function_exists('generateOrderNumber')) {
    function generateOrderNumber($separator = '-')
    {
        $prefix = 'BERP';
        $lastOrder = Order::where('order_number', '!=', '')->whereNotNull('order_number')->orderByRaw("CAST(SUBSTRING_INDEX(order_number, '-', -1) AS UNSIGNED) DESC")->latest('id')->first();

        return $prefix . $separator . ($lastOrder ? explode($separator, $lastOrder->order_number)[1] + 1 ?? 1 : 1);
    }
}

if (!function_exists('make_number')) {
    function make_number($numeric_len = 1)
    {
        if ($numeric_len == 0) {
            return '';
        }
        $final = '';
        for ($i = 0; $i < $numeric_len; $i++) {
            $final .= '' . mt_rand(0, 9);
        }
        return $final;
    }
}

/**
 * Generate random number string.
 */
if (! function_exists('random_numbers')) {
    function random_numbers($length = 16)
    {
        $string = '';
        $numbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        while (($len = strlen($string)) < $length) {
            $size = $length - $len;
            $string .= '' . $numbers[mt_rand(0, count($numbers) - 1)];
        }

        return $string;
    }
}


if (!function_exists('generatePdfFromGotenberg')) {
    function generatePdfFromGotenberg(string $url, $filename = null, $filepath = null): ?string
    {
        try {
            $gotenbergUrl = env('GOTENBERG_URL', 'http://localhost:3000');

            $client = new Client();
            $healthCheck = $client->get($gotenbergUrl);
            if ($healthCheck->getStatusCode() !== 200) {
                Log::error('Gotenberg is not available.');
                return null;
            }

            $gotenberg = new Gotenberg();

            // Define the output file path
            $pdfDirectory = storage_path('app/public');
            if ($filepath) {
                $pdfDirectory = dirname($filepath);
            }

            // Ensure the directory exists
            if (!File::exists($pdfDirectory)) {
                File::makeDirectory($pdfDirectory, 0755, true, true);
            }

            // $pdfFilePath = ($filepath ?? storage_path('app/temp_order_receipt'));
            $pdfFilePath = ($filepath ?? storage_path('app/public'));

            Log::info('PDF File Path: ' . $pdfFilePath);

            // Convert the URL to PDF
            Log::info('Generating PDF from URL: ' . $url);
            Log::info('Gotenberg URL: ' . $gotenbergUrl);
            $request = $gotenberg->chromium($gotenbergUrl)->pdf();

            if ($filename) {
                $request = $request->outputFilename($filename);
            }

            $request = $request->url($url);

            // Save the PDF
            $filename = Gotenberg::save($request, $pdfFilePath);

            // $fullPath = $pdfFilePath . '/' . $filename;
            $fullPath = asset('/storage/' . $filename);
            Log::info('PDF saved to: ' . $fullPath);

            // Return the file path if it exists
            // return file_exists($fullPath) ? $fullPath  : null;
            return $fullPath ?? null;
        } catch (\Exception $e) {
            Log::error('Gotenberg error: ' . $e->getMessage());
            throw $e;
        }

        return null;
    }
    // function generatePdfFromGotenberg(string $url, $filepath = null, $public = false): ?string
    // {
    //     try {
    //         $gotenbergUrl = env('GOTENBERG_URL', 'http://localhost:3000');

    //         $client = new Client();
    //         $healthCheck = $client->get($gotenbergUrl);
    //         if ($healthCheck->getStatusCode() !== 200) {
    //             Log::error('Gotenberg is not available.');
    //             return null;
    //         }

    //         $gotenberg = new Gotenberg();

    //         // Define the output file path
    //         $pdfDirectory = storage_path('app/temp_order_receipt');
    //         if ($filepath) {
    //             $pdfDirectory = dirname($filepath);
    //         }

    //         // Ensure the directory exists
    //         if (!File::exists($pdfDirectory)) {
    //             File::makeDirectory($pdfDirectory, 0755, true, true);
    //         }

    //         $pdfFilePath = ($filepath ?? storage_path('app/temp_order_receipt'));
    //         Log::info('PDF file path: ' . $pdfFilePath);

    //         // Convert the URL to PDF
    //         Log::info('Generating PDF from URL: ' . $url);
    //         Log::info('Gotenberg URL: ' . $gotenbergUrl);
    //         $request = $gotenberg->chromium($gotenbergUrl)->pdf()->url($url);

    //         // Save the PDF
    //         $filename = Gotenberg::save($request, $pdfFilePath);

    //         $fullPath = $pdfFilePath . '/' . $filename;
    //         Log::info('PDF saved to: ' . $fullPath);

    //         // Return the file path if it exists
    //         return file_exists($fullPath) ? $fullPath  : null;
    //     } catch (\Exception $e) {
    //         Log::error('Gotenberg error: ' . $e->getMessage());
    //     }

    //     return null;
    // }

}


/**
 * Sync ids_id from IDS server using user phone_no .
 */
if (! function_exists('syncIdsId')) {
    function syncIdsId($bearer_token, $phone_no)
    {
        try {
            $client = new Client();
            $result = $client->get(config('ids-login.host') . '/api/login/check_user', [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $bearer_token
                ],
                'json' => [
                    'phone_no' => $phone_no
                ]
            ]);

            $data = json_decode($result->getBody()->getContents(), true);

            if (isset($data['data']['id'])) {
                User::where('phone_no', $phone_no)->update([
                    'ids_id' => $data['data']['id'],
                    'ids_hash' => $data['data']['user_hash']
                ]);
            }
        } catch (Exception $e) {
            Log::error($e->getMessage());
        }
    }
}

if (!function_exists('getLastCommitCode')) {
    function getLastCommitCode()
    {
        $currentBranch = trim(shell_exec('git rev-parse --abbrev-ref HEAD') ?? '');

        $latestCommit = shell_exec('git log -1 --pretty=%H') ?? '';

        return $currentBranch . " - " . substr($latestCommit, 0, 8); // prints the first 8 characters of the latest commit hash
    }
}
