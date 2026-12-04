<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    const STATUS_PENDING = 0;
    const STATUS_ACTIVE = 1;
    const STATUS_PAUSE = 2;
    const STATUS_CANCEL = -1;

    const ENROLLMENT_STATUS_PENDING = 0;
    const ENROLLMENT_STATUS_ACTIVE = 1;

    public const STATUSES = [
        self::STATUS_PENDING => 'Pending',
        self::STATUS_ACTIVE => 'Active',
        self::STATUS_PAUSE => 'Pause',
        self::STATUS_CANCEL => 'Cancel',
    ];

    public const ENROLLMENT_STATUSES = [
        self::ENROLLMENT_STATUS_PENDING => 'Pending',
        self::ENROLLMENT_STATUS_ACTIVE => 'Active',
    ];

    protected $casts = [
        'bill_start_at' => 'datetime',
        'expired_at' => 'datetime',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? 'Unknown';
    }

    public function getEnrollmentStatusLabelAttribute(): string
    {
        return self::ENROLLMENT_STATUSES[$this->enrollment_status] ?? 'Unknown';
    }
}
