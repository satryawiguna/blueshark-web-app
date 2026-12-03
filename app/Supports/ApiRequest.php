<?php

namespace App\Supports;

use Exception;
use GuzzleHttp\Client;
use App\Models\Settings;
use App\Models\Merchants;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use App\Models\PassportCredential;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use Illuminate\Database\Eloquent\Builder;
use GuzzleHttp\Exception\BadResponseException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

trait ApiRequest
{

    public $merchant_id = 2;

    protected function errorMessageResponseWithCode($message, $code = 403)
    {
        Log::error($message);

        return response()->json([
            'code' => $code,
            'message' => $message,
        ], $code);
    }

    protected function dataResponseWithCode(array $data, $code = 200)
    {
        return response()->json([
            'code' => $code,
            'data' => $data,
        ], $code);
    }

    protected function dataResponseWithCodeAndMessage(array $data, $code = 200, $message = '')
    {
        return response()->json([
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    protected function codeWithMessage($message, $code)
    {
        return response()->json([
            'code' => $code,
            'message' => $message,
        ], $code);
    }

    protected function filterRequestData(Builder $builder, Request $request)
    {
        if ($request->has('status_id')) $builder->where('status', $request->status_id);

        if ($request->has('order_by')) {
            foreach ($request->order_by as $order) {
                $builder->orderBy($order['column'], $order['direction'] ?? 'asc');
            }
        }

        if ($request->has('limit')) $builder->limit($request->limit);
    }

    protected function getBearerToken($merchant, $host, array $config)
    {
        $token = PassportCredential::getClientToken(name: $merchant, config: $merchant);

        if (!$token) {
            try {
                $request = $this->callApi($host . '/oauth/token', ['json' => $config], 'POST', true);
                if (200 === $request->getStatusCode()) {
                    $data = $request->getData(true);

                    PassportCredential::create([
                        'config_name' => $merchant,
                        'code' => $merchant,
                        'name' => $merchant,
                        'access_token' => $data['access_token'],
                        'expires_at' => now()->addSeconds($data['expires_in']),
                    ]);

                    return $data['access_token'];
                }
            } catch (Exception $e) {
                report($e);
            }
        }

        return $token;
    }

    /**
     * @return array|JsonResponse
     */
    public function callApi($url, array $data, $method = 'POST', $jsonResponse = false)
    {
        $client = new Client();

        info('==== API CALL: ' . $url . ' ====');
        info($data);

        // Add header json if not set.
        if (isset($data['json'])) {
            if (!isset($data['headers']['Accept']))
                $data['headers']['Accept'] = 'application/json';

            if (!isset($data['headers']['Content-Type']))
                $data['headers']['Content-Type'] = 'application/json';
        }

        try {
            $request = $client->request($method, $url, $data);

            $data = json_decode($request->getBody()->getContents(), true);
            $data['code'] = $request->getStatusCode();

            return $jsonResponse ? response()->json($data, $data['code']) : $data;
        } catch (ClientException $e) {
            return $this->logAndHandleException($e);
        } catch (ServerException $e) {
            return $this->logAndHandleException($e);
        }
    }

    protected function logAndHandleException(BadResponseException $e)
    {
        report($e);

        $error = json_decode($e->getResponse()->getBody()->getContents(), true);

        return response()->json(['code' => $e->getCode(), 'message' => $error['message'] ?? Str::limit($e->getMessage(), 98)], $e->getCode());
    }

    // public function callApiPayment($url, array $data, $method = 'POST', $jsonResponse = false)
    // {
    //     // Add header authorization if not set.
    //     if (!isset($data['headers']['Authorization']))
    //         $data['headers']['Authorization'] = 'Bearer ' . auth()->user()->e98_pay_token;

    //     $url = Str::startsWith($url, config('e98_pay.host')) ? $url : config('e98_pay.host') . '/' . trim($url, '/');

    //     return $this->callApi($url, $data, $method, $jsonResponse);
    // }

    public function callBluesharkApi($url, array $data, $method = 'POST')
    {
        Log::info("===CALL Blueshark API===");

        // Add header authorization if not set.
        if (!isset($data['headers']['Authorization']))
            $data['headers']['Authorization'] = 'Bearer ' . env('BLUESHARK_TOKEN');

        return $this->callApi(trim(env('BLUESHARK_HOST'), '/') . '/' . $url, $data, $method);
    }

    public function callApiWalletClient($url, array $data, $method = 'POST', $jsonResponse = false)
    {
        // Add header authorization if not set.
        if (!isset($data['headers']['Authorization'])) {
            // $token = PassportCredential::getClientToken(name: 'e98 Pay', config: 'e98_pay');
            $token = PassportCredential::getClientToken(name: 'Wallet', config: 'wallet');


            $data['headers']['Authorization'] = 'Bearer ' . $token;
        }

        $url = Str::startsWith($url, config('wallet.host')) ? $url : config('wallet.host') . '/' . trim($url, '/');

        return $this->callApi($url, $data, $method, $jsonResponse);
    }

    public function callApiBroadcast($url, array $data, $method = 'POST', $jsonResponse = false)
    {
        Log::info("===CALL BROADCAST API===");

        $token = Cache::remember('ycloud_token', 31536000, function () {
            $response = Http::asForm()->post(config('broadcast.host') . '/oauth/token', [
                'grant_type' => 'client_credentials',
                'client_id' => config('broadcast.client_id'),
                'client_secret' => config('broadcast.client_secret'),
            ]);

            $data = $response->json();

            // Optional: throw if error
            if (!isset($data['access_token'])) {
                throw new \Exception('Unable to get access token');
            }

            return $data['access_token'];
        });
        // Add header authorization if not set.
        if (!isset($data['headers']['Authorization']))
            $data['headers']['Authorization'] = 'Bearer ' . $token;

        return $this->callApi(trim(config('broadcast.host'), '/') . '/' . $url, $data, $method);
    }

    protected function convertToMultipartData(array $data)
    {
        $flatten = function ($array, $original_key = '') use (&$flatten) {
            $output = [];
            foreach ($array as $key => $value) {
                $new_key = $original_key;

                if (empty($original_key)) {
                    $new_key .= $key;
                } else {
                    $new_key .= '[' . $key . ']';
                }

                if (is_array($value)) {
                    $output = array_merge($output, $flatten($value, $new_key));
                } else {
                    $output[$new_key] = $value;
                }
            }

            return $output;
        };

        $array = $flatten($data);

        $multipart = [];
        foreach ($array as $key => $value) {
            if ($value instanceof UploadedFile)
                $multipart[] = [
                    'name'     => $key,
                    'contents' => $value->get(),
                    'filename' => $value->getClientOriginalName(),
                ];
            else
                $multipart[] = ['name'  => $key, 'contents' => $value];
        }

        return $multipart;
    }

    // protected function getMerchant($id) {
    //     $setting = Settings::where('app_name', request()->data_merchant_name)->first(['id', 'viewable_merchants']);

    //     if ($setting && in_array($id, $setting->viewable_merchants)) {
    //          return Merchants::find($id);
    //     }
    // }
}
