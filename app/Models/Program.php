<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasImageUrl;

    protected $fillable = ['name', 'code', 'description', 'image', 'status'];

    protected function casts(): array
    {
        return ['status' => 'boolean'];
    }
}
