<?php

namespace App\Policies;

use App\Models\User;

class PromotionTrackingReportPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct(User $user)
    {
        return $user->can('page_PromotionTrackingReport');
    }
}
