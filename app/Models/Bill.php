<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'amount',
        'frequency',
        'interval',
        'status',
        'is_grandfathered',
        'day_count_to_notify_before_due_date',
    ];

    protected $casts = [
        'day_count_to_notify_before_due_date' => 'array',
        'is_grandfathered' => 'boolean',
    ];

}
