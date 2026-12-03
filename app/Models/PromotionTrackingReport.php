<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionTrackingReport extends Model
{
    public $table = 'v_promotion_tracking_report';

    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    protected $casts = [
        'date' => 'date',
    ];
}
