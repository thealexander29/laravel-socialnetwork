<?php

namespace Tests\Unit\Models;

use App\Models\Comment;
use App\Models\Post;
use App\Models\PostImage;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_post_is_model(): void
    {
        User::factory()->create();
        $post = Post::factory()->create();
        $this->assertInstanceOf(Post::class, $post);
    }

    public function test_a_post_has_image(): void
    {
        User::factory()->create();
        $post = Post::factory()->create();
        $createdPostImage = PostImage::factory()->create(['post_id' => $post->id]);
        $postImage = PostImage::find($createdPostImage->id);
        $this->assertEquals($postImage, $post->image);
        $this->assertInstanceOf(PostImage::class, $post->image);
    }

    public function test_a_post_has_liked_users(): void
    {
        User::factory()->create();
        $post = Post::factory()->create();
        User::factory(2)->create();
        $users = User::all();
        $userIds = $users->pluck('id')->toArray();
        $post->likedUsers()->attach($userIds);
        $this->assertEquals($userIds, $post->likedUsers->pluck('id')->toArray());
        $this->assertInstanceOf(Collection::class, $post->likedUsers);
    }

    public function test_a_post_can_get_date_attribute(): void
    {
        User::factory()->create();
        $post = Post::factory()->create();
        $this->travel(1)->minute();
        $this->assertEquals('1 minute ago', $post->date);
    }

    public function test_a_post_has_reposted_post(): void
    {
        User::factory()->create();
        $createdRepostedPost = Post::factory()->create();
        $repostedPost = Post::find($createdRepostedPost->id);
        $post = Post::factory()->create(['reposted_id' => $repostedPost->id]);
        $this->assertEquals($repostedPost, $post->repostedPost);
        $this->assertInstanceOf(Post::class, $post->repostedPost);
    }

    public function test_a_post_has_reposted_by_posts(): void
    {
        User::factory()->create();
        $post = Post::factory()->create();
        Post::factory(2)->create(['reposted_id' => $post->id]);
        $repostedPosts = Post::query()->where('reposted_id', $post->id)->get();
        $this->assertEquals($repostedPosts, $post->repostedByPosts);
        $this->assertInstanceOf(Collection::class, $post->repostedByPosts);
    }

    public function test_a_post_has_comments(): void
    {
        User::factory()->create();
        $post = Post::factory()->create();
        Comment::factory(2)->create(['post_id' => $post->id]);
        $comments = Comment::query()->where('post_id', $post->id)->get();
        $this->assertEquals($comments, $post->comments);
        $this->assertInstanceOf(Collection::class, $post->comments);
    }

    public function test_a_post_has_user(): void
    {
        $createdUser = User::factory()->create();
        $user = User::find($createdUser->id);
        $post = Post::factory()->create(['user_id' => $user->id]);
        $this->assertEquals($user, $post->user);
        $this->assertInstanceOf(User::class, $post->user);
    }
}
