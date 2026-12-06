<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasImageUrl;

    protected $fillable = ['title', 'excerpt', 'content', 'image', 'author', 'published_at', 'status'];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'status' => 'boolean',
        ];
    }
}
