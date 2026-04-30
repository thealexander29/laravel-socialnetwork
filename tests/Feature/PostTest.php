<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\PostImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_post_index_can_be_viewed_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $authUser = User::factory()->create();
        Post::factory(5)->create(['user_id' => $authUser->id]);
        $posts = Post::query()->latest()->get();
        $this->travel(1)->minute();
        $response = $this->actingAs($authUser)->getJson($this->getPostIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonPosts($posts),
        ]);
    }

    public function test_a_post_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->getJson($this->getPostIndexUri());
        $response->assertUnauthorized();
    }

    public function test_a_post_index_with_empty_posts_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->getJson($this->getPostIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => [],
        ]);
    }

    public function test_a_post_index_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $authUser = User::factory()->create();
        $anotherUser = User::factory()->create();
        Post::factory(3)->create(['user_id' => $authUser->id]);
        Post::factory(3)->create(['user_id' => $anotherUser->id]);
        Post::factory()->create(['user_id' => $authUser->id, 'reposted_id' => 1]);
        Post::factory()->create(['user_id' => $authUser->id, 'reposted_id' => 2]);
        $posts = Post::query()->where('user_id', $authUser->id)->get();
        $parentComment = Comment::factory()->create(['user_id' => $authUser->id, 'post_id' => 1, 'parent_id' => null]);
        Comment::factory()->create(['user_id' => $authUser->id, 'post_id' => 1, 'parent_id' => $parentComment->id]);
        Comment::factory()->create(['user_id' => $authUser->id, 'post_id' => 2, 'parent_id' => null]);
        foreach ($posts as $post) {
            if ($post->id % 2 === 0) {
                $authUser->likedPosts()->toggle($post->id);
            }
        }
        $posts = Post::query()->where('user_id', $authUser->id)->latest()->get();
        $this->travel(1)->minute();
        $response = $this->actingAs($authUser)->getJson($this->getPostIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonPosts($posts, $authUser),
        ]);
    }

    public function test_a_post_can_be_stored_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $authUser = User::factory()->create();
        $data = [
            'title'   => 'Test post',
            'content' => 'Test content',
        ];
        $this->travel(1)->minute();
        $response = $this->actingAs($authUser)->postJson($this->getPostStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::POSTS_DATABASE, 1);
        $post = Post::query()->first();
        $response->assertExactJson([
            'data' => $this->makeJsonPost($post),
        ]);
    }

    public function test_a_post_cannot_be_stored_by_guest(): void
    {
        $data = [
            'title'   => 'Test post',
            'content' => 'Test content',
        ];
        $response = $this->postJson($this->getPostStoreUri(), $data);
        $response->assertUnauthorized();
        $this->assertDatabaseCount(self::POSTS_DATABASE, 0);
    }

    public function test_a_post_with_full_data_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $authUser = User::factory()->create();
        $image = PostImage::factory()->create(['user_id' => $authUser->id]);
        PostImage::factory()->create(['user_id' => $authUser->id]);
        $data = [
            'title'    => 'Test post',
            'content'  => 'Test content',
            'image_id' => $image->id,
        ];
        $this->travel(1)->minute();
        $response = $this->actingAs($authUser)->postJson($this->getPostStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::POSTS_DATABASE, 1);
        $post = Post::query()->first();
        $response->assertExactJson([
            'data' => $this->makeJsonPost($post),
        ]);
    }

    public function test_a_post_with_empty_data_cannot_be_stored(): void
    {
        $authUser = User::factory()->create();
        $response = $this->actingAs($authUser)->postJson($this->getPostStoreUri());
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'title',
            'content',
        ]);
        $this->assertDatabaseCount(self::POSTS_DATABASE, 0);
    }

    public function test_a_post_with_empty_title_cannot_be_stored(): void
    {
        $authUser = User::factory()->create();
        $data = [
            'title'   => '',
            'content' => 'Test content',
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('title');
        $this->assertDatabaseCount(self::POSTS_DATABASE, 0);
    }

    public function test_a_post_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $authUser = User::factory()->create();
        $data = [
            'title'   => 123,
            'content' => 'Test content',
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('title');
        $this->assertDatabaseCount(self::POSTS_DATABASE, 0);
    }

    public function test_a_post_with_empty_content_cannot_be_stored(): void
    {
        $authUser = User::factory()->create();
        $data = [
            'title'   => 'Test title',
            'content' => '',
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('content');
        $this->assertDatabaseCount(self::POSTS_DATABASE, 0);
    }

    public function test_a_post_with_invalid_type_of_content_cannot_be_stored(): void
    {
        $authUser = User::factory()->create();
        $data = [
            'title'   => 'Test title',
            'content' => 123,
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('content');
        $this->assertDatabaseCount(self::POSTS_DATABASE, 0);
    }

    public function test_a_post_with_invalid_type_of_image_id_cannot_be_stored(): void
    {
        $authUser = User::factory()->create();
        $data = [
            'title'    => 'Test title',
            'content'  => 'Test content',
            'image_id' => 'test',
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('image_id');
        $this->assertDatabaseCount(self::POSTS_DATABASE, 0);
    }

    public function test_a_post_with_invalid_value_of_image_id_cannot_be_stored(): void
    {
        $authUser = User::factory()->create();
        $data = [
            'title'    => 'Test title',
            'content'  => 'Test content',
            'image_id' => 10,
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('image_id');
        $this->assertDatabaseCount(self::POSTS_DATABASE, 0);
    }

    public function test_a_post_toggle_like_can_be_submitted_by_auth_user(): void
    {
        $this->withoutExceptionHandling();;
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);
        $response = $this->actingAsUser()->postJson($this->getPostToggleLikeUri($post->id));
        $response->assertOk();
        $response->assertExactJson([
            'is_liked'    => true,
            'likes_count' => 1,
        ]);
    }

    public function test_a_post_toggle_like_cannot_be_submitted_by_guest(): void
    {;
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);
        $response = $this->postJson($this->getPostToggleLikeUri($post->id));
        $response->assertUnauthorized();
    }

    public function test_a_post_toggle_like_with_relations_can_be_submitted(): void
    {
        $this->withoutExceptionHandling();
        $authUser = User::factory()->create();
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);
        $authUser->likedPosts()->toggle($post->id);
        $response = $this->actingAs($authUser)->postJson($this->getPostToggleLikeUri($post->id));
        $response->assertOk();
        $response->assertExactJson([
            'is_liked'    => false,
            'likes_count' => 0,
        ]);
    }

    public function test_a_post_toggle_like_with_invalid_type_of_id_cannot_be_submitted(): void
    {
        $response = $this->actingAsUser()->postJson($this->getUserToggleFollowingUri('test'));
        $response->assertNotFound();
    }

    public function test_a_post_toggle_like_with_invalid_value_of_id_cannot_be_submitted(): void
    {
        $response = $this->actingAsUser()->postJson($this->getUserToggleFollowingUri(10));
        $response->assertNotFound();
    }

    public function test_a_post_repost_can_be_submitted_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $authUser = User::factory()->create();
        $post = Post::factory()->create();
        $data = [
            'title'   => 'Test post',
            'content' => 'Test content',
        ];
        $this->travel(1)->minute();
        $response = $this->actingAs($authUser)->postJson($this->getPostRepostUri($post->id), $data);
        $response->assertOk();
        $this->assertDatabaseCount(self::POSTS_DATABASE, 2);
        $response->assertExactJson([
            'success' => true,
        ]);
    }

    public function test_a_post_repost_cannot_be_submitted_by_guest(): void
    {
        User::factory()->create();
        $post = Post::factory()->create();
        $data = [
            'title'   => 'Test post',
            'content' => 'Test content',
        ];
        $response = $this->postJson($this->getPostRepostUri($post->id), $data);
        $response->assertUnauthorized();
        $this->assertDatabaseCount(self::POSTS_DATABASE, 1);
    }

    public function test_a_post_repost_with_empty_data_cannot_be_submitted(): void
    {
        $authUser = User::factory()->create();
        $post = Post::factory()->create();
        $response = $this->actingAs($authUser)->postJson($this->getPostRepostUri($post->id));
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'title',
            'content',
        ]);
        $this->assertDatabaseCount(self::POSTS_DATABASE, 1);
    }

    public function test_a_post_repost_with_empty_title_cannot_be_submitted(): void
    {
        $authUser = User::factory()->create();
        $post = Post::factory()->create();
        $data = [
            'title'   => '',
            'content' => 'Test content',
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostRepostUri($post->id), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('title');
        $this->assertDatabaseCount(self::POSTS_DATABASE, 1);
    }

    public function test_a_post_repost_with_invalid_type_of_title_cannot_be_submitted(): void
    {
        $authUser = User::factory()->create();
        $post = Post::factory()->create();
        $data = [
            'title'   => 123,
            'content' => 'Test content',
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostRepostUri($post->id), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('title');
        $this->assertDatabaseCount(self::POSTS_DATABASE, 1);
    }

    public function test_a_post_repost_with_empty_content_cannot_be_submitted(): void
    {
        $authUser = User::factory()->create();
        $post = Post::factory()->create();
        $data = [
            'title'   => 'Test title',
            'content' => '',
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostRepostUri($post->id), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('content');
        $this->assertDatabaseCount(self::POSTS_DATABASE, 1);
    }

    public function test_a_post_repost_with_invalid_type_of_content_cannot_be_submitted(): void
    {
        $authUser = User::factory()->create();
        $post = Post::factory()->create();
        $data = [
            'title'   => 'Test title',
            'content' => 123,
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostRepostUri($post->id), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('content');
        $this->assertDatabaseCount(self::POSTS_DATABASE, 1);
    }

    public function test_a_post_repost_with_invalid_type_of_id_cannot_be_submitted(): void
    {
        $authUser = User::factory()->create();
        $data = [
            'title'   => 'Test title',
            'content' => 'Test content',
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostRepostUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_post_repost_with_invalid_value_of_id_cannot_be_submitted(): void
    {
        $authUser = User::factory()->create();
        $data = [
            'title'   => 'Test title',
            'content' => 'Test content',
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostRepostUri(10), $data);
        $response->assertNotFound();
    }

    public function test_a_post_comment_can_be_submitted_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $authUser = User::factory()->create();
        $post = Post::factory()->create();
        $data = [
            'body' => 'Test body',
        ];
        $this->travel(1)->minute();
        $response = $this->actingAs($authUser)->postJson($this->getPostCommentUri($post->id), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::COMMENTS_DATABASE, 1);
        $comment = Comment::query()->first();
        $response->assertExactJson([
            'data' => $this->makeJsonComment($comment),
        ]);
    }

    public function test_a_post_comment_cannot_be_submitted_by_guest(): void
    {
        User::factory()->create();
        $post = Post::factory()->create();
        $data = [
            'body' => 'Test body',
        ];
        $response = $this->postJson($this->getPostCommentUri($post->id), $data);
        $response->assertUnauthorized();
        $this->assertDatabaseCount(self::COMMENTS_DATABASE, 0);
    }

    public function test_a_post_comment_with_full_data_can_be_submitted(): void
    {
        $this->withoutExceptionHandling();
        $authUser = User::factory()->create();
        $post = Post::factory()->create();
        $comment = Comment::factory()->create();
        $data = [
            'body'      => 'Test body',
            'parent_id' => $comment->id,
        ];
        $this->travel(1)->minute();
        $response = $this->actingAs($authUser)->postJson($this->getPostCommentUri($post->id), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::COMMENTS_DATABASE, 2);
        $comment = Comment::query()->find(2);
        $response->assertExactJson([
            'data' => $this->makeJsonComment($comment),
        ]);
    }

    public function test_a_post_comment_with_empty_data_cannot_be_submitted(): void
    {
        $authUser = User::factory()->create();
        $post = Post::factory()->create();
        $response = $this->actingAs($authUser)->postJson($this->getPostCommentUri($post->id));
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'body',
        ]);
        $this->assertDatabaseCount(self::COMMENTS_DATABASE, 0);
    }

    public function test_a_post_comment_with_empty_body_cannot_be_submitted(): void
    {
        $authUser = User::factory()->create();
        $post = Post::factory()->create();
        $data = [
            'body' => '',
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostCommentUri($post->id), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('body');
        $this->assertDatabaseCount(self::COMMENTS_DATABASE, 0);
    }

    public function test_a_post_comment_with_invalid_type_of_body_cannot_be_submitted(): void
    {
        $authUser = User::factory()->create();
        $post = Post::factory()->create();
        $data = [
            'body' => 123,
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostCommentUri($post->id), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('body');
        $this->assertDatabaseCount(self::COMMENTS_DATABASE, 0);
    }

    public function test_a_post_comment_with_invalid_type_of_parent_id_cannot_be_submitted(): void
    {
        $authUser = User::factory()->create();
        $post = Post::factory()->create();
        $data = [
            'body'      => 'Test body',
            'parent_id' => 'test',
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostCommentUri($post->id), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('parent_id');
        $this->assertDatabaseCount(self::COMMENTS_DATABASE, 0);
    }

    public function test_a_post_comment_with_invalid_value_of_parent_id_cannot_be_submitted(): void
    {
        $authUser = User::factory()->create();
        $post = Post::factory()->create();
        $data = [
            'body'      => 'Test body',
            'parent_id' => 10,
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostCommentUri($post->id), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('parent_id');
        $this->assertDatabaseCount(self::COMMENTS_DATABASE, 0);
    }

    public function test_a_post_comment_with_invalid_type_of_id_cannot_be_submitted(): void
    {
        $authUser = User::factory()->create();
        $data = [
            'body' => 'Test body',
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostCommentUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_post_comment_with_invalid_value_of_id_cannot_be_submitted(): void
    {
        $authUser = User::factory()->create();
        $data = [
            'body' => 'Test body',
        ];
        $response = $this->actingAs($authUser)->postJson($this->getPostCommentUri(10), $data);
        $response->assertNotFound();
    }

    public function test_a_post_comment_list_can_be_viewed_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $post = Post::factory()->create();
        Comment::factory(5)->create(['post_id' => $post->id]);
        $comments = Comment::query()->latest()->get();
        $this->travel(1)->minute();
        $response = $this->actingAsUser()->getJson($this->getPostCommentListUri($post->id));
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonComments($comments),
        ]);
    }

    public function test_a_post_comment_list_cannot_be_viewed_by_guest(): void
    {
        User::factory()->create();
        $post = Post::factory()->create();
        $response = $this->getJson($this->getPostCommentListUri($post->id));
        $response->assertUnauthorized();
    }

    public function test_a_post_comment_list_with_empty_posts_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $post = Post::factory()->create();
        $response = $this->actingAsUser()->getJson($this->getPostCommentListUri($post->id));
        $response->assertOk();
        $response->assertExactJson([
            'data' => [],
        ]);
    }

    public function test_a_post_comment_list_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $post = Post::factory()->create();
        $anotherPost = Post::factory()->create();
        $parentComment = Comment::factory()->create(['post_id' => $post->id, 'parent_id' => null]);
        Comment::factory()->create(['post_id' => $post->id, 'parent_id' => $parentComment->id]);
        Comment::factory()->create(['post_id' => $anotherPost->id, 'parent_id' => null]);
        $comments = Comment::query()->where('post_id', $post->id)->latest()->get();
        $this->travel(1)->minute();
        $response = $this->actingAsUser()->getJson($this->getPostCommentListUri($post->id));
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonComments($comments),
        ]);
    }

    public function test_a_post_comment_list_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsUser()->postJson($this->getPostCommentListUri('test'));
        $response->assertNotFound();
    }

    public function test_a_post_comment_list_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsUser()->postJson($this->getPostCommentListUri(10));
        $response->assertNotFound();
    }
}
