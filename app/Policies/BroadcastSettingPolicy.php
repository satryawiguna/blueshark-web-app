<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class BroadcastSettingPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        return Auth::user()->role === 'system_admin';
    }
}
