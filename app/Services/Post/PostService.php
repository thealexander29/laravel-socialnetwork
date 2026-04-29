<?php

namespace App\Services\Post;

use App\Models\LikedPost;
use App\Models\Post;
use App\Models\PostImage;
use App\Models\User;
use App\Services\PostImage\PostImageService;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PostService implements PostServiceInterface
{
    public static function store(array $data): Post|false
    {
        try {
            DB::beginTransaction();
            $imageId = $data['image_id'] ?? null;
            $post = Post::query()->create(self::prepareDataToStore($data));
            if (isset($imageId)) {
                self::processImage($post, $imageId);
            }
            PostImageService::clearStorage();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $post;
    }

    private static function prepareDataToStore(array $data): array
    {
        unset($data['image_id']);
        return array_merge($data, [
            'user_id' => auth()->id(),
        ]);
    }

    private static function processImage(Post $post, int $imageId): void
    {
        $image = PostImage::query()->find($imageId);
        $image->update([
            'post_id' => $post->id,
        ]);
    }

    public static function repost(Post $post, array $data): Post
    {
        return Post::query()->create(array_merge($data, [
            'user_id'     => auth()->id(),
            'reposted_id' => $post->id,
        ]));
    }

    public static function getPostsByAuthUser(): Collection
    {
        return self::getPostsByUser(auth()->user());
    }

    public static function getPostsByUser(User $user): Collection
    {
        $posts = Post::query()
            ->where('user_id', $user->id)
            ->withCount('repostedByPosts')
            ->latest()
            ->get();
        return self::prepareLikedPosts($posts);
    }

    private static function prepareLikedPosts(Collection $posts): Collection
    {
        $likedIds = LikedPost::query()
            ->where('user_id', auth()->id())
            ->get('post_id')
            ->pluck('post_id')
            ->toArray();
        foreach ($posts as $post) {
            if (in_array($post->id, $likedIds)) {
                $post->is_liked = true;
            }
        }
        return $posts;
    }

    public static function getFollowingPosts(): Collection
    {
        $followedIds = auth()->user()->followings()->get()->pluck('id')->toArray();
        $likedIds = LikedPost::query()
            ->where('user_id', auth()->id())
            ->get('post_id')
            ->pluck('post_id')
            ->toArray();
        return Post::query()->whereIn('user_id', $followedIds)
            ->whereNotIn('id', $likedIds)
            ->withCount('repostedByPosts')
            ->latest()
            ->get();
    }

    public static function toggleLike(Post $post): array
    {
        $res = auth()->user()->likedPosts()->toggle($post->id);
        $post = $post->fresh();
        return [
            'is_liked'    => count($res['attached'] ?? []) > 0,
            'likes_count' => $post->likedUsers->count(),
        ];
    }
}
