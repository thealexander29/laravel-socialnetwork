<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostImage\StoreRequest;
use App\Http\Resources\PostImage\PostImageResource;
use App\Services\PostImage\PostImageService;

class PostImageController extends Controller
{
    public function store(StoreRequest $request): PostImageResource
    {
        $postImage = PostImageService::store($request);
        return new PostImageResource($postImage);
    }
}
