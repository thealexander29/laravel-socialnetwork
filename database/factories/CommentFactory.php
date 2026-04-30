<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'body'      => $this->faker->text,
            'user_id'   => User::query()->get()->random()->id,
            'post_id'   => Post::query()->get()->random()->id,
            'parent_id' => Comment::query()->count() > 0 ? Comment::query()->get()->random()->id : null,
        ];
    }
}
