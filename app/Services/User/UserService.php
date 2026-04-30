<?php

namespace App\Services\User;

use App\Models\LikedPost;
use App\Models\Post;
use App\Models\SubscriberFollowing;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserService implements UserServiceInterface
{
    public static function getUsersWithoutAuthUser(): Collection
    {
        $users = User::query()->whereNot('id', auth()->id())->get();
        $followingIds = SubscriberFollowing::query()->where('subscriber_id', auth()->id())
            ->get('following_id')
            ->pluck('following_id')
            ->toArray();
        foreach ($users as $user) {
            if (in_array($user->id, $followingIds)) {
                $user->is_followed = true;
            }
        }
        return $users;
    }

    public static function toggleFollowing(User $user): array
    {
        $res = auth()->user()->followings()->toggle($user->id);
        return [
            'is_followed' => count($res['attached'] ?? []) > 0,
        ];
    }

    public static function getUserStat(array $data): array
    {
        $userId = isset($data['user_id']) ? (int)$data['user_id'] : auth()->id();
        $postIds = Post::query()->where('user_id', $userId)->get('id')->pluck('id')->toArray();
        return [
            'subscribers_count' => SubscriberFollowing::query()->where('following_id', $userId)->count(),
            'followings_count'  => SubscriberFollowing::query()->where('subscriber_id', $userId)->count(),
            'likes_count'       => LikedPost::query()->whereIn('post_id', $postIds)->count(),
            'posts_count'       => count($postIds),
        ];
    }
}
