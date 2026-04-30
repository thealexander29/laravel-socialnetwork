<?php

namespace Tests;

use App\Models\Comment;
use App\Models\LikedPost;
use App\Models\Post;
use App\Models\PostImage;
use App\Models\SubscriberFollowing;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected const POSTS_DATABASE = 'posts';
    protected const POST_IMAGES_DATABASE = 'post_images';
    protected const COMMENTS_DATABASE = 'comments';
    protected const INDEX_URI = '/';
    protected const USER_INDEX_URI = '/api/users';
    protected const USER_POSTS_TEMPLATE = '/api/users/{id}/posts';
    protected const USER_TOGGLE_FOLLOWING_TEMPLATE = '/api/users/{id}/toggle_following';
    protected const USER_FOLLOWING_POSTS_URI = '/api/users/following_posts';
    protected const USER_STATS_URI = '/api/users/stats';
    protected const POST_INDEX_URI = '/api/posts';
    protected const POST_STORE_URI = '/api/posts';
    protected const POST_TOGGLE_LIKE_TEMPLATE = '/api/posts/{id}/toggle_like';
    protected const POST_REPOST_TEMPLATE = '/api/posts/{id}/repost';
    protected const POST_COMMENT_TEMPLATE = '/api/posts/{id}/comment';
    protected const POST_COMMENT_LIST_TEMPLATE = '/api/posts/{id}/comment';
    protected const POST_IMAGE_STORE_URI = '/api/post_images';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getUserIndexUri(): string
    {
        return self::USER_INDEX_URI;
    }

    protected function getUserPostsUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::USER_POSTS_TEMPLATE);
    }

    protected function getUserToggleFollowingUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::USER_TOGGLE_FOLLOWING_TEMPLATE);
    }

    protected function getUserFollowingPostsUri(): string
    {
        return self::USER_FOLLOWING_POSTS_URI;
    }

    protected function getUserStatsUri(): string
    {
        return self::USER_STATS_URI;
    }

    protected function getPostIndexUri(): string
    {
        return self::POST_STORE_URI;
    }

    protected function getPostStoreUri(): string
    {
        return self::POST_STORE_URI;
    }

    protected function getPostToggleLikeUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::POST_TOGGLE_LIKE_TEMPLATE);
    }

    protected function getPostRepostUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::POST_REPOST_TEMPLATE);
    }

    protected function getPostCommentUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::POST_COMMENT_TEMPLATE);
    }

    protected function getPostCommentListUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::POST_COMMENT_LIST_TEMPLATE);
    }

    protected function getPostImageStoreUri(): string
    {
        return self::POST_IMAGE_STORE_URI;
    }

    protected function makeUser(): User
    {
        return User::query()->firstOrcreate([
            'email' => 'test_user@test.ru',
        ], [
            'name'     => 'Test User',
            'email'    => 'test_user@test.ru',
            'password' => 'test_user',
        ]);
    }

    protected function actingAsUser(): TestCase
    {
        return $this->actingAs($this->makeUser());
    }

    protected function makeJsonUsers(Collection $users, ?User $authUser = null): array
    {
        return $users->map(fn (User $user) => $this->makeJsonUser($user, $authUser))->toArray();
    }

    protected function makeJsonUser(?User $user, ?User $authUser = null): ?array
    {
        $isFollowed = false;
        if ($authUser !== null) {
            $followingIds = SubscriberFollowing::query()->where('subscriber_id', $authUser->id)
                ->get('following_id')
                ->pluck('following_id')
                ->toArray();
            if (in_array($user->id, $followingIds)) {
                $isFollowed = true;
            }
        }
        return $user ? [
            'id'          => $user->id,
            'name'        => $user->name,
            'email'       => $user->email,
            'is_followed' => $isFollowed,
        ] : null;
    }

    protected function makeJsonPosts(Collection $posts, ?User $authUser = null): array
    {
        return $posts->map(fn (Post $post) => $this->makeJsonPost($post, $authUser))->toArray();
    }

    protected function makeJsonPost(?Post $post, ?User $authUser = null): ?array
    {
        $isLiked = false;
        if ($authUser !== null) {
            $likedIds = LikedPost::query()
                ->where('user_id', $authUser->id)
                ->get('post_id')
                ->pluck('post_id')
                ->toArray();
            if (in_array($post->id, $likedIds)) {
                $isLiked = true;
            }
        }
        return $post ? [
            'id'                      => $post->id,
            'title'                   => $post->title,
            'content'                 => $post->content,
            'image_url'               => $post->image?->url,
            'user'                    => $this->makeJsonUser($post->user),
            'date'                    => $post->date,
            'is_liked'                => $isLiked,
            'likes_count'             => $post->likedUsers->count() ?? 0,
            'reposted_post'           => $this->makeJsonRepost($post->repostedPost),
            'comments_count'          => $post->comments->count() ?? 0,
            'reposted_by_posts_count' => $post->repostedByPosts->count() ?? 0,
        ] : null;
    }

    protected function makeJsonRepost(?Post $post): ?array
    {
        return $post ? [
            'id'        => $post->id,
            'title'     => $post->title,
            'content'   => $post->content,
            'image_url' => $post->image?->url,
            'user'      => $this->makeJsonUser($post->user),
        ] : null;
    }

    protected function makeJsonComments(Collection $comments): array
    {
        return $comments->map(fn (Comment $comment) => $this->makeJsonComment($comment))->toArray();
    }

    protected function makeJsonComment(?Comment $comment): ?array
    {
        return $comment ? [
            'id'                => $comment->id,
            'body'              => $comment->body,
            'user'              => $this->makeJsonUser($comment->user),
            'date'              => $comment->date,
            'answered_for_user' => $comment->parent?->user->name,
        ] : null;
    }

    protected function makeJsonPostImage(?PostImage $postImage): ?array
    {
        return $postImage ? [
            'id'   => $postImage->id,
            'path' => $postImage->path,
            'url'  => $postImage->url,
        ] : null;
    }
}
