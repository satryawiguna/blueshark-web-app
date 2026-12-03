<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Subscription extends Model
{
    use HasFactory;

    public const OTP_TTL_MINUTES = 5;

    public const OTP_MAX_ATTEMPTS = 5;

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
        'otp_expires_at' => 'datetime',
        'otp_attempts' => 'integer',
    ];

    public function issueOtp(string $otp): void
    {
        $this->forceFill([
            'otp_hash' => Hash::make($otp),
            'otp_expires_at' => now()->addMinutes(self::OTP_TTL_MINUTES),
            'otp_attempts' => 0,
        ])->save();
    }

    public function verifyOtp(string $otp): bool
    {
        if (
            ! $this->otp_hash
            || ! $this->otp_expires_at
            || $this->otp_expires_at->isPast()
            || $this->otp_attempts >= self::OTP_MAX_ATTEMPTS
        ) {
            return false;
        }

        if (! Hash::check($otp, $this->otp_hash)) {
            $this->increment('otp_attempts');

            return false;
        }

        $this->forceFill([
            'otp_hash' => null,
            'otp_expires_at' => null,
            'otp_attempts' => 0,
        ])->save();

        return true;
    }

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
