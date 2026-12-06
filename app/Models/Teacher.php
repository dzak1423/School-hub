<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasImageUrl;

    protected $fillable = ['name', 'position', 'subject', 'photo', 'bio'];

    protected function imageColumn(): string
    {
        return 'photo';
    }
}
