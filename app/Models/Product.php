<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    const PRODUCT_COLOURS = 'product_colour';

    const PROMO_SOLO_BIKE = 'Promo Solo Bike';

    protected $guarded = [];

    public function accessories()
    {
        return $this->belongsToMany(Accessory::class, 'accessory_product');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function setColourIdsAttribute($value)
    {
        $this->attributes['colour_ids'] = is_array($value) ? implode(',', $value) : $value;
    }

    public function getColourIdsAttribute($value)
    {
        return $value ? explode(',', $value) : [];
    }
}
