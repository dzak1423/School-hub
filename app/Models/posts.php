<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class posts extends Model
{
    //
    protected $fillable = [
        'title',
        'excerpt',
        'content',
        'image',
        'author',
        'status',
        'published_at',
    ];
}
