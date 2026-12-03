<?php

namespace App\Helpers;

use App\Models\ClientCredentialServer;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Log;

class Bpg
{

    private $access_token;
    private $unit_test;

    public function __construct()
    {
        $this->access_token = config('bpg.token');
        $this->unit_test = env('UNIT_TEST', false);
    }

    public function getPaymentModes()
    {
        $host = config('bpg.host');
        if (!$host) {
            return [];
        }

        try {
            $client = new Client();
            $result = $client->request('get', $host . '/api/payment_modes', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $this->access_token
                ]
            ]);
            $result = json_decode($result->getBody()->getContents(), true);
            return $result['data'];
        } catch (ClientException $e) {
            report($e);
        }
    }

    public function requestPayment($amount, $mode, $id, $payment_reference, $notify_url, $redirect_url)
    {
        try {
            $host = config('bpg.host');
            if (!$host) {
                Log::info('BPG Host not found');
                throw new \Exception('BPG Host not found');
                return [];
            }

            if ($this->unit_test === true) {
                return ['url' => 'https://mock-bpg.test'];
            }

            Log::info("====SEND BPG REQUEST====");
            Log::info([
                'payment_reference' => $payment_reference,
                'payment_amount' => $amount,
                'payment_modes' => $mode,
                'notify_url' => $notify_url,
                'redirect_back_url' => $redirect_url
            ]);

            $client = new Client();
            $result = $client->request('post', $host . '/api/payment_request', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $this->access_token
                ],
                'json' => [
                    'payment_reference' => $payment_reference,
                    'payment_amount' => $amount,
                    'payment_modes' => $mode,
                    'notify_url' => $notify_url,
                    'redirect_back_url' => $redirect_url
                ]
            ]);
            $result = json_decode($result->getBody()->getContents(), true);

            Log::info("NOTIFY URL: " . $notify_url);
            Log::info("REDIRECT URL: " . $redirect_url);

            return $result['data'];
        } catch (\Throwable $th) {
            throw $th;
            Log::error("====ERROR BPG REQUEST====");
            Log::error($th->getMessage());
        }
    }

    public function requestPaymentQR($url)
    {

        if ($this->unit_test === true) {
            return ['qrCode' => 'https://mock-bpg.test'];
        }

        $client = new Client();
        $result = $client->request('get', $url . '?only_qr=1', [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json'
            ]
        ]);

        logger("=====Only QR======");

        $result = json_decode($result->getBody()->getContents(), true);

        logger($result);
        return $result['data'];
    }
}
