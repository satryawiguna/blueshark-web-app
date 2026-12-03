<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    const STATUS_PENDING = 0;
    const STATUS_PROCESSING = 1;
    const STATUS_ACTIVE = 2;
    const STATUS_REJECTED = -1;

    //scope status pending
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    //scope status processing
    public function scopeProcessing($query)
    {
        return $query->where('status', self::STATUS_PROCESSING);
    }

    //scope status active
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
