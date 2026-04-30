<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\LikedPost;
use App\Models\Post;
use App\Models\SubscriberFollowing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_index_can_be_viewed_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $users = User::factory(5)->create();
        $response = $this->actingAsUser()->getJson($this->getUserIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonUsers($users),
        ]);
    }

    public function test_a_user_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->getJson($this->getUserIndexUri());
        $response->assertUnauthorized();
    }

    public function test_a_user_index_with_empty_users_exact_auth_user_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->getJson($this->getUserIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => [],
        ]);
    }

    public function test_a_user_index_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $authUser = User::factory()->create();
        $users = User::factory(5)->create();
        foreach ($users as $user) {
            if ($user->id % 2 === 0) {
                $authUser->followings()->toggle($user->id);
            }
        }
        $response = $this->actingAs($authUser)->getJson($this->getUserIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonUsers($users, $authUser),
        ]);
    }

    public function test_a_user_posts_can_be_viewed_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        Post::factory(5)->create(['user_id' => $user->id]);
        $posts = Post::query()->latest()->get();
        $this->travel(1)->minute();
        $response = $this->actingAsUser()->getJson($this->getUserPostsUri($user->id));
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonPosts($posts),
        ]);
    }

    public function test_a_user_posts_cannot_be_viewed_by_guest(): void
    {
        $user = User::factory()->create();
        $response = $this->getJson($this->getUserPostsUri($user->id));
        $response->assertUnauthorized();
    }

    public function test_a_user_posts_with_empty_posts_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->getJson($this->getUserPostsUri($user->id));
        $response->assertOk();
        $response->assertExactJson([
            'data' => [],
        ]);
    }

    public function test_a_user_posts_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $authUser = User::factory()->create();
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        Post::factory(3)->create(['user_id' => $user->id]);
        Post::factory(3)->create(['user_id' => $anotherUser->id]);
        Post::factory()->create(['user_id' => $user->id, 'reposted_id' => 1]);
        Post::factory()->create(['user_id' => $user->id, 'reposted_id' => 2]);
        $posts = Post::query()->where('user_id', $user->id)->get();
        $parentComment = Comment::factory()->create(['user_id' => $user->id, 'post_id' => 1, 'parent_id' => null]);
        Comment::factory()->create(['user_id' => $user->id, 'post_id' => 1, 'parent_id' => $parentComment->id]);
        Comment::factory()->create(['user_id' => $user->id, 'post_id' => 2, 'parent_id' => null]);
        foreach ($posts as $post) {
            if ($post->id % 2 === 0) {
                $authUser->likedPosts()->toggle($post->id);
            }
        }
        $posts = Post::query()->where('user_id', $user->id)->latest()->get();
        $this->travel(1)->minute();
        $response = $this->actingAs($authUser)->getJson($this->getUserPostsUri($user->id));
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonPosts($posts, $authUser),
        ]);
    }

    public function test_a_user_posts_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsUser()->getJson($this->getUserPostsUri('test'));
        $response->assertNotFound();
    }

    public function test_a_user_posts_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsUser()->getJson($this->getUserPostsUri(10));
        $response->assertNotFound();
    }

    public function test_a_user_toggle_following_can_be_submitted_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAsUser()->postJson($this->getUserToggleFollowingUri($user->id));
        $response->assertOk();
        $response->assertExactJson([
            'is_followed' => true,
        ]);
    }

    public function test_a_user_toggle_following_cannot_be_submitted_by_guest(): void
    {
        $user = User::factory()->create();
        $response = $this->postJson($this->getUserToggleFollowingUri($user->id));
        $response->assertUnauthorized();
    }

    public function test_a_user_toggle_following_with_relations_can_be_submitted(): void
    {
        $this->withoutExceptionHandling();
        $authUser = User::factory()->create();
        $user = User::factory()->create();
        $authUser->followings()->toggle($user->id);
        $response = $this->actingAs($authUser)->postJson($this->getUserToggleFollowingUri($user->id));
        $response->assertOk();
        $response->assertExactJson([
            'is_followed' => false,
        ]);
    }

    public function test_a_user_toggle_following_with_invalid_type_of_id_cannot_be_submitted(): void
    {
        $response = $this->actingAsUser()->postJson($this->getUserToggleFollowingUri('test'));
        $response->assertNotFound();
    }

    public function test_a_user_toggle_following_with_invalid_value_of_id_cannot_be_submitted(): void
    {
        $response = $this->actingAsUser()->postJson($this->getUserToggleFollowingUri(10));
        $response->assertNotFound();
    }

    public function test_a_user_following_posts_can_be_viewed_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $authUser = User::factory()->create();
        $user = User::factory()->create();
        Post::factory(5)->create(['user_id' => $user->id]);
        $authUser->followings()->toggle($user->id);
        $this->travel(1)->minute();
        $posts = Post::query()->latest()->get();
        $response = $this->actingAs($authUser)->getJson($this->getUserFollowingPostsUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonPosts($posts),
        ]);
    }

    public function test_a_user_following_posts_cannot_be_viewed_by_guest(): void
    {
        $response = $this->getJson($this->getUserFollowingPostsUri());
        $response->assertUnauthorized();
    }

    public function test_a_user_following_posts_with_empty_posts_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->getJson($this->getUserFollowingPostsUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => [],
        ]);
    }

    public function test_a_user_following_posts_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $authUser = User::factory()->create();
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        Post::factory(3)->create(['user_id' => $user->id]);
        Post::factory(3)->create(['user_id' => $anotherUser->id]);
        Post::factory()->create(['user_id' => $user->id, 'reposted_id' => 1]);
        Post::factory()->create(['user_id' => $user->id, 'reposted_id' => 2]);
        $posts = Post::query()->where('user_id', $user->id)->get();
        $parentComment = Comment::factory()->create(['user_id' => $user->id, 'post_id' => 1, 'parent_id' => null]);
        Comment::factory()->create(['user_id' => $user->id, 'post_id' => 1, 'parent_id' => $parentComment->id]);
        Comment::factory()->create(['user_id' => $user->id, 'post_id' => 2, 'parent_id' => null]);
        foreach ($posts as $post) {
            if ($post->id % 2 === 0) {
                $authUser->likedPosts()->toggle($post->id);
            }
        }
        $likedIds = LikedPost::query()
            ->where('user_id', $authUser->id)
            ->get('post_id')
            ->pluck('post_id')
            ->toArray();
        $posts = Post::query()->where('user_id', $user->id)->whereNotIn('id', $likedIds)->latest()->get();
        $authUser->followings()->toggle($user->id);
        $this->travel(1)->minute();
        $response = $this->actingAs($authUser)->getJson($this->getUserFollowingPostsUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonPosts($posts, $authUser),
        ]);
    }

    public function test_a_user_stats_can_be_viewed_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $data = [
            'user_id' => $user->id,
        ];
        $response = $this->actingAsUser()->postJson($this->getUserStatsUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => [
                'subscribers_count' => 0,
                'followings_count'  => 0,
                'likes_count'       => 0,
                'posts_count'       => 0,
            ],
        ]);
    }

    public function test_a_user_stats_cannot_be_viewed_by_guest(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id' => $user->id,
        ];
        $response = $this->postJson($this->getUserStatsUri(), $data);
        $response->assertUnauthorized();
    }

    public function test_a_user_stats_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $authUser = User::factory()->create();
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $authUser->followings()->toggle($user->id);
        $anotherUser->followings()->toggle($user->id);
        $user->followings()->toggle($anotherUser->id);
        Post::factory(6)->create(['user_id' => $user->id]);
        Post::factory(2)->create(['user_id' => $anotherUser->id]);
        $postIds = Post::query()->where('user_id', $user->id)->get('id')->pluck('id')->toArray();
        foreach ($postIds as $postId) {
            if ($postId % 2 === 0) {
                $authUser->likedPosts()->toggle($postId);
            }
        }
        $data = [
            'user_id' => $user->id,
        ];
        $response = $this->actingAs($authUser)->postJson($this->getUserStatsUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => [
                'subscribers_count' => SubscriberFollowing::query()->where('following_id', $user->id)->count(),
                'followings_count'  => SubscriberFollowing::query()->where('subscriber_id', $user->id)->count(),
                'likes_count'       => LikedPost::query()->whereIn('post_id', $postIds)->count(),
                'posts_count'       => count($postIds),
            ]
        ]);
        $response->assertExactJson([
            'data' => [
                'subscribers_count' => 2,
                'followings_count'  => 1,
                'likes_count'       => 3,
                'posts_count'       => 6,
            ]
        ]);
    }

    public function test_a_user_stats_with_empty_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $anotherUser->followings()->toggle($user->id);
        $user->followings()->toggle($anotherUser->id);
        $post = Post::factory()->create(['user_id' => $user->id]);
        Post::factory()->create(['user_id' => $anotherUser->id]);
        $anotherUser->likedPosts()->toggle($post->id);
        $response = $this->actingAs($user)->postJson($this->getUserStatsUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => [
                'subscribers_count' => 1,
                'followings_count'  => 1,
                'likes_count'       => 1,
                'posts_count'       => 1,
            ],
        ]);
    }

    public function test_a_user_stats_with_invalid_type_of_user_id_cannot_be_viewed(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id' => 'test',
        ];
        $response = $this->actingAs($user)->postJson($this->getUserStatsUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('user_id');
    }

    public function test_a_user_stats_with_invalid_value_of_user_id_cannot_be_viewed(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id' => 10,
        ];
        $response = $this->actingAs($user)->postJson($this->getUserStatsUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('user_id');
    }
}
