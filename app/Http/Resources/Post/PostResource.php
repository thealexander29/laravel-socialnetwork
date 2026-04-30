<?php

namespace App\Http\Resources\Post;

use App\Http\Resources\User\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                      => $this->id,
            'title'                   => $this->title,
            'content'                 => $this->content,
            'image_url'               => $this->image?->url,
            'user'                    => new UserResource($this->user),
            'date'                    => $this->date,
            'is_liked'                => $this->is_liked ?? false,
            'likes_count'             => $this->likedUsers?->count() ?? 0,
            'reposted_post'           => new RepostedPostResource($this->repostedPost),
            'comments_count'          => $this->comments_count ?? 0,
            'reposted_by_posts_count' => $this->reposted_by_posts_count ?? 0,
        ];
    }
}
