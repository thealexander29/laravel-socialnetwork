<?php

namespace App\Services\Comment;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;

class CommentService implements CommentServiceInterface
{
    public static function store(Post $post, array $data): Comment|false
    {
        return Comment::query()->create(array_merge($data, [
            'post_id' => $post->id,
            'user_id' => auth()->id(),
        ]));
    }

    public static function getByPost(Post $post): Collection
    {
        return $post->comments()->latest()->get();
    }
}
