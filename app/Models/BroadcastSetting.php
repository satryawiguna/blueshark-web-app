<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BroadcastSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'provider',
        'configuration',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected function configuration(): Attribute
    {
        return Attribute::make(
            fn(string|null $value) => $value ? json_decode($value, true) : [],
            fn(array $value) => json_encode($value),
        );
    }
}
