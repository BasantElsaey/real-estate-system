<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key','value'
    ];

    // we don't need timestamps for settings
    public $timestamps = false;
}
