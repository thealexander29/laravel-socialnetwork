<?php

namespace App\Services\Post;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface PostServiceInterface
{
    public static function store(array $data): Post|false;
    public static function repost(Post $post, array $data): Post;
    public static function getPostsByAuthUser(): Collection;
    public static function getPostsByUser(User $user): Collection;
    public static function getFollowingPosts(): Collection;
    public static function toggleLike(Post $post): array;
}
