<?php


namespace App\Services\BroadcastServiceProviders;


use GuzzleHttp\Client;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class BaseClientProvider extends BaseProvider
{
    /**
     * @var string
     */
    protected $apiKey;

    /**
     * @var string
     */
    protected $apiUrl;

    /**
     * Perform a HTTP POST request.
     *
     * @param $endpoint
     * @param array $options
     * @param array $headers
     * @return mixed
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    protected function post($endpoint, array $options = [], array $headers = [])
    {
        return $this->request('POST', $endpoint, $options, $headers);
    }

    /**
     * Perform a HTTP request.
     *
     * @param $method
     * @param $endpoint
     * @param array $options
     * @param array $headers
     * @return mixed
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    protected function request($method, $endpoint, array $options = [], array $headers = [])
    {
        if (isset($this->debug)) {
            dd($options + ['headers' => $this->setHeaders($headers)]);
        }

        try {

            $request = $this->client()->request($method, $this->apiUrl . '/' . trim($endpoint, '/'), $options + [
                'headers' => $this->setHeaders($headers),
            ]);

            return json_decode($request->getBody()->getContents());
        } catch (\Exception $e) {
            Log::error('Broadcast Service Provider Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * @return Client
     */
    protected function client()
    {
        return new Client();
    }

    protected function setHeaders(array $headers = [])
    {
        return $headers + ['X-API-Key' => $this->apiKey, 'accept' => 'application/json', 'content-type' => 'application/json'];
    }

    /**
     * Perform a HTTP GET request.
     *
     * @param $endpoint
     * @param array $options
     * @param array $headers
     * @return mixed
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    protected function get($endpoint, array $options = [], array $headers = [])
    {
        return $this->request('GET', $endpoint, $options, $headers);
    }

    /**
     * Perform a HTTP PATCH request.
     *
     * @param $endpoint
     * @param array $options
     * @param array $headers
     * @return mixed
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    protected function patch($endpoint, array $options = [], array $headers = [])
    {
        return $this->request('PATCH', $endpoint, $options, $headers);
    }
}
