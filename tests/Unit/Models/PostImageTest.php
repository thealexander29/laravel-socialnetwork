<?php

namespace Tests\Unit\Models;

use App\Models\Post;
use App\Models\PostImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_post_image_is_model(): void
    {
        User::factory()->create();
        Post::factory()->create();
        $postImage = PostImage::factory()->create();
        $this->assertInstanceOf(PostImage::class, $postImage);
    }

    public function test_a_post_image_can_get_url_attribute(): void
    {
        User::factory()->create();
        Post::factory()->create();
        $postImage = PostImage::factory()->create();
        $this->assertEquals(url("storage/{$postImage->path}"), $postImage->url);
    }
}
