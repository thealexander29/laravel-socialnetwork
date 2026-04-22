<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Post extends Model
{
    protected $table = 'posts';
    protected $guarded = false;
    protected $with = ['image'];

    public function image(): HasOne
    {
        return $this
            ->hasOne(PostImage::class, 'post_id', 'id')
            ->whereNotNull('post_id');
    }

    public function getDateAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }
}
