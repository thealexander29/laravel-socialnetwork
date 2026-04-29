<?php

namespace App\Services\PostImage;

use App\Http\Requests\PostImage\StoreRequest;
use App\Models\PostImage;
use Illuminate\Support\Facades\Storage;

class PostImageService implements PostImageServiceInterface
{
    public static function store(StoreRequest $request): PostImage
    {
        $path = Storage::disk('public')->put('/images', $request['image']);
        return PostImage::query()->create([
            'path'    => $path,
            'user_id' => auth()->id(),
        ]);
    }

    public static function clearStorage(): void
    {
        $images = PostImage::query()->where('user_id', auth()->id())->whereNull('post_id')->get();
        foreach ($images as $image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
        }
    }
}
