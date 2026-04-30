<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'       => $this->faker->word,
            'content'     => $this->faker->text,
            'user_id'     => User::query()->get()->random()->id,
            'reposted_id' => Post::query()->count() > 0 ? Post::query()->get()->random()->id : null,
        ];
    }
}
