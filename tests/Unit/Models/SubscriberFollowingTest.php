<?php

namespace Models;

use App\Models\SubscriberFollowing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriberFollowingTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_subscriber_following_is_model(): void
    {
        $subscriber = User::factory()->create();
        $following = User::factory()->create();
        $subscriberFollowing = SubscriberFollowing::query()->create([
            'subscriber_id' => $subscriber->id,
            'following_id'  => $following->id,
        ]);
        $this->assertInstanceOf(SubscriberFollowing::class, $subscriberFollowing);
    }
}
