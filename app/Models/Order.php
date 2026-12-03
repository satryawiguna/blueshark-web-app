<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class)->where('status', '!=', -1);
    }

    public function paymentAmount()
    {
        return $this->payments()->where('status', '!=', -1)->sum('amount');
    }

    public function bikes()
    {
        return $this->hasMany(OrderBikeDetails::class);
    }

    public function accessories()
    {
        return $this->hasMany(OrderAccessoriesDetails::class);
    }

    public function extension()
    {
        return $this->hasOne(OrderExtension::class);
    }

    public function colours()
    {
        return $this->hasManyThrough(
            MasterOption::class,
            OrderBikeDetails::class,
            'order_id',
            'id',
            'id',
            'colour'
        );
    }

    public function getColourNamesAttribute()
    {
        $colourIds = $this->bikes()->pluck('colour');

        return MasterOption::whereIn('id', $colourIds)->pluck('option_value')->toArray();
    }

    protected function orderStatus(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->status == -1) {
                    return 'Cancelled';
                } elseif ($this->status == 0) {
                    return 'Pending';
                } elseif ($this->status == 1) {
                    return 'Completed';
                } else {
                    return 'Unknown';
                }
            },
        );
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withSum('payments', 'amount');
    }

    public function getPaymentStatusAttribute(): string
    {
        $balance = 0;

        if ($this->paymentAmount() > 0) {
            $balance = round($this->paymentAmount() - $this->total_w_tax, 2);

            if ($balance == 0) {
                return 'Fully Paid';
            } elseif ($balance > 0) {
                return 'Overpaid';
            } else {
                return 'Partially Paid';
            }
        } else {
            return 'Not Paid';
        }
        // $paid = $this->payments_sum_amount ?? 0;
        // $due = $this->total_w_tax;

        // if ($paid == 0) return 'Not Paid';
        // if ($paid < $due) return 'Partially Paid';
        // if ($paid == $due) return 'Fully Paid';
        // return 'Overpaid';
    }
    // protected function paymentStatus(): Attribute
    // {
    //     return Attribute::make(
    //         get: function () {
    //             $balance = 0;

    //             if ($this->paymentAmount() > 0) {
    //                 $balance = round($this->paymentAmount() - $this->total_w_tax, 2);

    //                 if ($balance == 0) {
    //                     return 'Fully Paid';
    //                 } else if ($balance > 0) {
    //                     return 'Overpaid';
    //                 } else {
    //                     return 'Partially Paid';
    //                 }
    //             } else {
    //                 return 'Not Paid';
    //             }
    //         },
    //     );
    // }
}
