<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterOption extends Model
{
    protected $table = 'master_options';

    protected $guarded = [];

    public static function ValidCombination($name, $value): bool
    {
        return !self::where('option_name', $name)
            ->where('option_value', $value)
            ->exists();
    }
}
