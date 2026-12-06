<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasImageUrl;

    protected $fillable = ['name', 'description', 'image'];
}
