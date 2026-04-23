<?php

namespace App\Http\Controllers;

use App\Http\Resources\Post\PostResource;
use App\Http\Resources\User\UserResource;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $users = User::whereNot('id', auth()->id())->get();
        return UserResource::collection($users);
    }

    public function post(User $user): AnonymousResourceCollection
    {
        return PostResource::collection($user->posts);
    }
}
