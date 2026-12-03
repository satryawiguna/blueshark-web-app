<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccessoryProduct extends Model
{
    protected $table = 'accessory_product';

    public $timestamps = false;

    public function accesory()
    {
        return $this->belongsTo(Accessory::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
