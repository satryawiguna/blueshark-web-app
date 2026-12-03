<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderBikeDetails extends Model
{
    protected $guarded = [];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function colour()
    {
        return $this->belongsTo(MasterOption::class, 'colour');
    }

    public function bike()
    {
        return $this->belongsTo(Product::class, 'code', 'code');
    }
}
