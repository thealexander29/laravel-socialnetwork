<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostImage extends Model
{
    protected $table = 'post_images';
    protected $guarded = false;

    public function getUrlAttribute(): string
    {
        return url("storage/{$this->path}");
    }
}
