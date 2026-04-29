<?php

namespace App\Services\PostImage;

use App\Http\Requests\PostImage\StoreRequest;
use App\Models\PostImage;

interface PostImageServiceInterface
{
    public static function store(StoreRequest $request): PostImage;
    public static function clearStorage(): void;
}
