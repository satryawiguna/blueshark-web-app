<?php

namespace App\Http\Controllers;

use App\Models\AccessToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AccessTokenController extends Controller
{
    public function index(Request $request)
    {
        Log::info('Access Token Controller index');
        $token = $request->get('token');

        $access_token = AccessToken::where('token', $token)->first();

        Log::info("===Access token===");
        if (!$access_token) {
            Auth::logout();

            return redirect()->route('showLoginForm')
                ->with('message', 'Your token is invalid, please re-login.');
        }

        Auth::logout();

        Log::info("===Expired at===");

        if ($access_token->expired_at && $access_token->expired_at < now()) {
            return redirect()->route('showLoginForm')
                ->with('message', 'Your token has expired, please re-login.');
        }

        $token_data = json_decode($access_token->data);
        $data = $token_data->data;
        // dd($data);

        Log::info("===Token type===");
        switch ($token_data->type) {
            case AccessToken::TOKEN_TYPE_USER_LOGIN:
                $user = User::find($data->user->id);

                if (!$user) {
                    return redirect()->route('showLoginForm')
                        ->with('message', 'For your account safety, please re-login.');
                }

                Auth::login($user);

                return redirect('/customer')
                    ->with('message', 'Signed in successfully.');

                break;

            default:
                return redirect()->route('showLoginForm')
                    ->with('message', 'Your token is invalid, please re-login.');
                break;
        }
    }
}
