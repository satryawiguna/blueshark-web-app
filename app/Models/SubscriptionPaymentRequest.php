<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPaymentRequest extends Model
{
    const STATUS_PENDING = 0;
    const STATUS_PAID = 1;
    const STATUS_FAILED = -1;

    public const STATUSES = [
        self::STATUS_PENDING => 'Pending',
        self::STATUS_PAID => 'Paid',
        self::STATUS_FAILED => 'Failed',
    ];

    //fillables
    protected $fillable = [
        'user_id',
        'bill_code',
        'amount',
        'fpx_payment_reference',
        'fpx_payment_status',
        'failure_reason',
        'is_resolve',
        'support_notes',
        'manual_payment_link',
        'manual_link_created_by'
    ];

    public const FPX_STATUSES = [
        'R00' => 'Successfully completed',
        'R01' => 'Insufficient funds',
        'R02' => 'Account closed',
        'R03' => 'No account / unable to locate account',
        'R05' => 'Withdrawal frequency exceeded the allowable value',
        'R07' => 'DDA is terminated or revoked by buyer',
        'R09' => 'Withdrawal limit exceeded the allowable value',
        'R10' => 'DDA approval in progress; DDA not authorized',
        'R13' => 'Receiving Fl not supported or qualified to participate',
        'R16' => 'Account frozen',
        'R19' => 'Invalid amount',
        'R21' => 'Invalid Seller ID',
        'R22' => 'Invalid buyer individual ID number',
        'R26' => 'Mandatory field error',
        'R27' => 'Trace number error',
        'R32' => 'CFT File Format Error',
        'R41' => 'Invalid transaction code',
        'NRR' => 'Transaction Incomplete; No response from Payer Bank',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bill()
    {
        return $this->belongsTo(Bill::class, 'bill_code', 'code');
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }
}
