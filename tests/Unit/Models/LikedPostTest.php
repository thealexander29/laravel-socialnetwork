<?php

namespace Tests\Unit\Models;

use App\Models\LikedPost;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LikedPostTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_liked_post_is_model(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();
        $likedPost = LikedPost::query()->create([
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);
        $this->assertInstanceOf(LikedPost::class, $likedPost);
    }
}
