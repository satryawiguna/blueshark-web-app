<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use Exception;

class PassportCredential extends Model
{
    use HasFactory;

    protected $fillable = [
        'config_name',
        'code',
        'name',
        'access_token',
        'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime:Y-m-d H:i:s'
    ];

    /**
     *
     */
    public static function getClientToken(
        string $name,
        string $config = 'ids-login',
        bool $new_token = false
    ): ?string {
        Log::info("===Get client token for " . $name . "===");

        $code = Str::snake(Str::lower($name));
        $credential = self::where('code', $code)->first();
        if (!$credential) {
            $code = Str::snake(Str::lower($name));
            return self::requestClientToken(name: $name, config: $code);
        }
        if ($new_token) {
            return self::requestClientToken(name: $credential->name, config: $credential->config);
        }
        // Check if token has expired.
        if ($credential->expires_at && $credential->expires_at->isPast()) {
            return self::requestClientToken(name: $credential->name, config: $credential->config);
        }

        Log::info("===Access token for " . $name . "===");
        Log::info($credential->access_token);

        return $credential->access_token;
    }

    /**
     *
     */
    public static function requestClientToken(
        string $name,
        string $config
    ): ?string {
        Log::info("===Request client token for " . $name . "===");

        $code = Str::snake(Str::lower($name));
        $config_data = config($config);
        Log::info([$config_data, $config]);
        if (empty($config_data)) {
            return null;
        }
        /**
         * Have to modify config data because the data does not match format.
         */
        switch ($config) {
            case 'ids-login':
                $form_params = [
                    'grant_type' => 'client_credentials',
                    'client_id' => $config_data['client_credentials']['client_id'],
                    'client_secret' => $config_data['client_credentials']['secret'],
                    'udid' => $config_data['udid']
                ];
                break;
            default:
                $form_params = [
                    'grant_type' => 'client_credentials',
                    'client_id' => $config_data['client_id'],
                    'client_secret' => $config_data['client_secret']
                ];
        }
        $credential = self::where('code', $code)->first();
        try {
            $client = new Client();
            $result = $client->request('post', $config_data['host'] . '/oauth/token', [
                'form_params' => $form_params
            ]);
            $token = json_decode($result->getBody()->getContents(), true);
            Log::info("===Client token for " . $name . "===");
            Log::debug($token);
            if ($credential) {
                $credential->update([
                    'access_token' => $token['access_token'],
                    'expires_at' => now()->addSeconds($token['expires_in'])
                ]);
            } else {
                self::create([
                    'config_name' => $config,
                    'code' => $code,
                    'name' => $name,
                    'access_token' => $token['access_token'],
                    'expires_at' => now()->addSeconds($token['expires_in'])
                ]);
            }
            return $token['access_token'];
        } catch (Exception $e) {
            report($e);
        }
        return null;
    }
}
