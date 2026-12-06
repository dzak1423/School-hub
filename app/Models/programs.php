<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class programs extends Model
{
    //
    protected $fillable = [
        'name',
        'code',
        'description',
        'image',
        'status',
    ];
}
