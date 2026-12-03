<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessToken extends Model
{
    use HasFactory;

    const TOKEN_TYPE_USER_LOGIN = 'user_login';

    protected $fillable = [
        'token',
        'data',
        'expired_at',
    ];

    // protected $casts = [
    //     'data' => 'json',
    // ];

    public function createUserLoginAccessToken($user_id, $expired_at = null)
    {


        $user = User::find($user_id);

        if (!$user) {
            return null;
        }

        $token = str_replace('.', '-', bcrypt(date('YmdHis') . random_numbers(5) . $user->id));

        $expired_at = $expired_at ?? now()->addDays(7);

        $data = json_encode([
            "type" => self::TOKEN_TYPE_USER_LOGIN,
            "data" => [
                "user" => [
                    "id" => $user->id,
                    "name" => $user->name,
                    "phone_no" => $user->phone_no,
                ]
            ],
        ]);

        return $this->create([
            'token' => $token,
            'data' => $data,
            'expired_at' => $expired_at,
        ]);
    }
}
