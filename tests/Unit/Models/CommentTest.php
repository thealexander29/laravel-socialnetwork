<?php

namespace Tests\Unit\Models;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_comment_is_model(): void
    {
        User::factory()->create();
        Post::factory()->create();
        $comment = Comment::factory()->create();
        $this->assertInstanceOf(Comment::class, $comment);
    }

    public function test_a_comment_has_user(): void
    {
        $createdUser = User::factory()->create();
        $user = User::find($createdUser->id);
        Post::factory()->create();
        $comment = Comment::factory()->create(['user_id' => $user->id]);
        $this->assertEquals($user, $comment->user);
        $this->assertInstanceOf(User::class, $comment->user);
    }

    public function test_a_comment_can_get_date_attribute(): void
    {
        User::factory()->create();
        Post::factory()->create();
        $comment = Comment::factory()->create();
        $this->travel(1)->minute();
        $this->assertEquals('1 minute ago', $comment->date);
    }

    public function test_a_comment_has_parent(): void
    {
        User::factory()->create();
        Post::factory()->create();
        $createdParentComment = Comment::factory()->create();
        $parentComment = Comment::find($createdParentComment->id);
        $comment = Comment::factory()->create(['parent_id' => $parentComment->id]);
        $this->assertEquals($parentComment, $comment->parent);
        $this->assertInstanceOf(Comment::class, $comment->parent);
    }
}
