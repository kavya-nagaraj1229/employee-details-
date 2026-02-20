<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobile extends Model
{
    protected $table = 'mobile';

    protected $fillable = [
        'device_id',
        'version_no'
    ];
}