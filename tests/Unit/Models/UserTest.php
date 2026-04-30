<?php

namespace Tests\Unit\Models;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_is_model(): void
    {
        $user = User::factory()->create();
        $this->assertInstanceOf(User::class, $user);
    }

    public function test_a_user_has_posts(): void
    {
        $user = User::factory()->create();
        Post::factory(2)->create(['user_id' => $user->id]);
        $posts = Post::query()->where('user_id', $user->id)->get();
        $this->assertEquals($posts, $user->posts);
        $this->assertInstanceOf(Collection::class, $user->posts);
    }

    public function test_a_user_has_followings(): void
    {
        $user = User::factory()->create();
        User::factory(2)->create();
        $followings = User::query()->whereNot('id', $user->id)->get();
        $followingIds = $followings->pluck('id')->toArray();
        $user->followings()->attach($followingIds);
        $this->assertEquals($followingIds, $user->followings->pluck('id')->toArray());
        $this->assertInstanceOf(Collection::class, $user->followings);
    }

    public function test_a_user_has_liked_posts(): void
    {
        $user = User::factory()->create();
        Post::factory(2)->create();
        $posts = Post::all();
        $postIds = $posts->pluck('id')->toArray();
        $user->likedPosts()->attach($postIds);
        $this->assertEquals($postIds, $user->likedPosts->pluck('id')->toArray());
        $this->assertInstanceOf(Collection::class, $user->likedPosts);
    }
}
