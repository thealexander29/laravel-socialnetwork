<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\StatRequest;
use App\Http\Resources\Post\PostResource;
use App\Http\Resources\User\UserResource;
use App\Models\User;
use App\Services\Post\PostService;
use App\Services\User\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $users = UserService::getUsersWithoutAuthUser();
        return UserResource::collection($users);
    }

    public function post(User $user): AnonymousResourceCollection
    {
        $posts = PostService::getPostsByUser($user);
        return PostResource::collection($posts);
    }

    public function toggleFollowing(User $user): array
    {
        return UserService::toggleFollowing($user);
    }

    public function followingPost(): AnonymousResourceCollection
    {
        $posts = PostService::getFollowingPosts();
        return PostResource::collection($posts);
    }

    public function stat(StatRequest $request): JsonResponse
    {
        $data = $request->validated();
        return response()->json([
            'data' => UserService::getUserStat($data),
        ]);
    }
}
