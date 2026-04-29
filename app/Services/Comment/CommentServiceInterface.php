<?php

namespace App\Services\Comment;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;

interface CommentServiceInterface
{
    public static function store(Post $post, array $data): Comment|false;
    public static function getByPost(Post $post): Collection;
}
