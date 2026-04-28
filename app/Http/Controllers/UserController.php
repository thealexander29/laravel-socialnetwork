<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\StatRequest;
use App\Http\Resources\Post\PostResource;
use App\Http\Resources\User\UserResource;
use App\Models\LikedPost;
use App\Models\Post;
use App\Models\SubscriberFollowing;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $users = User::whereNot('id', auth()->id())->get();
        $followingIds = SubscriberFollowing::where('subscriber_id', auth()->id())
            ->get('following_id')
            ->pluck('following_id')
            ->toArray();
        foreach ($users as $user) {
            if (in_array($user->id, $followingIds)) {
                $user->is_followed = true;
            }
        }
        return UserResource::collection($users);
    }

    public function post(User $user): AnonymousResourceCollection
    {
        $posts = $user->posts()->withCount('repostedByPosts')->latest()->get();
        $posts = $this->prepareLikedPosts($posts);
        return PostResource::collection($posts);
    }

    public function toggleFollowing(User $user): array
    {
        $res = auth()->user()->followings()->toggle($user->id);
        return [
            'is_followed' => count($res['attached'] ?? []) > 0,
        ];
    }

    public function followingPost(): AnonymousResourceCollection
    {
        $followedIds = auth()->user()->followings()->get()->pluck('id')->toArray();
        $likedIds = LikedPost::where('user_id', auth()->id())
            ->get('post_id')
            ->pluck('post_id')
            ->toArray();
        $posts = Post::whereIn('user_id', $followedIds)
            ->whereNotIn('id', $likedIds)
            ->withCount('repostedByPosts')
            ->latest()
            ->get();
        return PostResource::collection($posts);
    }

    private function prepareLikedPosts(Collection $posts): Collection
    {
        $likedIds = LikedPost::where('user_id', auth()->id())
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

    public function stat(StatRequest $request): JsonResponse
    {
        $data = $request->validated();
        $userId = isset($data['user_id']) ? (int)$data['user_id'] : auth()->id();
        $postIds = Post::where('user_id', $userId)->get('id')->pluck('id')->toArray();
        return response()->json(['data' => [
            'subscribers_count' => SubscriberFollowing::where('following_id', $userId)->count(),
            'followings_count'  => SubscriberFollowing::where('subscriber_id', $userId)->count(),
            'likes_count'       => LikedPost::whereIn('post_id', $postIds)->count(),
            'posts_count'       => count($postIds),
        ]]);
    }
}
