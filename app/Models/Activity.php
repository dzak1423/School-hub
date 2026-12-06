<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasImageUrl;

    protected $fillable = ['title', 'description', 'image', 'activity_date', 'location'];

    protected function casts(): array
    {
        return ['activity_date' => 'date'];
    }
}
