<?php

namespace App\Http\Controllers;

use App\Http\Requests\Post\CommentRequest;
use App\Http\Requests\Post\RepostRequest;
use App\Http\Requests\Post\StoreRequest;
use App\Http\Resources\Comment\CommentResource;
use App\Http\Resources\Post\PostResource;
use App\Models\Post;
use App\Services\Comment\CommentService;
use App\Services\Post\PostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PostController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $posts = PostService::getPostsByAuthUser();
        return PostResource::collection($posts);
    }

    public function store(StoreRequest $request): PostResource|JsonResponse
    {
        $data = $request->validated();
        $post = PostService::store($data);
        return $post ? new PostResource($post) : response()->json([
            'error' => 'Error to add post',
        ]);
    }

    public function repost(RepostRequest $request, Post $post): JsonResponse
    {
        $data = $request->validated();
        $repost = PostService::repost($post, $data);
        return response()->json([
            'success' => empty($repost) === false,
        ]);
    }

    public function toggleLike(Post $post): array
    {
        return PostService::toggleLike($post);
    }

    public function comment(Post $post, CommentRequest $request): CommentResource
    {
        $data = $request->validated();
        $comment = CommentService::store($post, $data);
        return new CommentResource($comment);
    }

    public function commentList(Post $post): AnonymousResourceCollection
    {
        $comments = CommentService::getByPost($post);
        return CommentResource::collection($comments);
    }
}
