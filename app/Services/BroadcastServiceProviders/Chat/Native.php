<?php


namespace App\Services\BroadcastServiceProviders\Chat;

use Exception;
use App\Models\User;
use App\Helpers\PhoneHelper;
use App\Supports\ApiRequest;
use App\Supports\PosReceipt;
use Illuminate\Http\JsonResponse;
use App\Services\BroadcastServiceProviders\BaseProvider;
use App\Supports\Invoice;
use Illuminate\Support\Facades\Log;

class Native extends BaseProvider
{
    use ApiRequest;

    /**
     * @inheritDoc
     */
    public function broadcast($message)
    {
        try {
            $data = $this->convertToMultipartData([
                'country_code' => PhoneHelper::getCountryCode($this->recipient),
                'phone_no' => PhoneHelper::getLocalPhoneNumber($this->recipient),
                'message' => $message,
            ]);

            if ('create_order' === $this->template || 'status_90' === $this->template) {
                // $receipt = (new Invoice($this->order))->generate('receipt')->asPdf();
                $orderNumber = $this->order->order_number;

                // $tenant = explode('-', $orderNumber)[0];

                // Log::info('Order Tenant ID :' . $tenant);

                // $host = parse_url(env('APP_URL'), PHP_URL_HOST);
                // $url = 'https://' . $tenant . '.' . $host . '/pos-receipt/' . $orderNumber;
                try {
                    $url = env('APP_URL') . '/pos-receipt/' . $orderNumber;
                    $receipt = generatePdfFromGotenberg($url);

                    if ($receipt) {
                        Log::info('==== RECEIPT PATH ====');
                        Log::info($receipt);

                        $data[] = [
                            'name'     => 'receipt',
                            'contents' => fopen($receipt, 'r'),
                            'filename' => basename($receipt),
                        ];
                    } else {
                        Log::info('==== RECEIPT NOT FOUND ====');
                        Log::info('URL: ' . $url);
                    }
                } catch (Exception $e) {
                    Log::info('==== RECEIPT NOT FOUND ====');
                    Log::info($e->getMessage());
                }
            }

            Log::info('==== RECEIPT DATA ====');
            info($data);

            $response = $this->callBluesharkApi('api/v3/ordering/send_receipt', [
                'multipart' => $data,
            ]);

            return is_array($response);
        } catch (Exception $e) {
            Log::info('==== RECEIPT NOT SEND TO APP CHAT ====');

            // report($e);

            return false;
        }
    }
}
