<?php

namespace App\Http\Controllers;

use App\Http\Requests\Post\StoreRequest;
use App\Http\Resources\Post\PostResource;
use App\Models\Post;
use App\Models\PostImage;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $posts = Post::where('user_id', auth()->id())->latest()->get();
        return PostResource::collection($posts);
    }

    public function store(StoreRequest $request): PostResource|JsonResponse
    {
        $data = $request->validated();
        try {
            DB::beginTransaction();
            $imageId = $data['image_id'] ?? null;
            unset($data['image_id']);
            $data['user_id'] = auth()->id();
            $post = Post::create($data);
            if (isset($imageId)) {
                $this->processImage($post, $imageId);
            }
            PostImage::clearStorage();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return response()->json([
                'error' => $exception->getMessage()
            ]);
        }
        return new PostResource($post);
    }

    private function processImage(Post $post, int $imageId): void
    {
        $image = PostImage::find($imageId);
        $image->update([
            'post_id' => $post->id,
        ]);
    }
}
