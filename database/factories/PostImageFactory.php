<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\PostImage;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PostImage>
 */
class PostImageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'path'    => $this->faker->imageUrl(),
            'post_id' => Post::query()->count() > 0 ? Post::query()->get()->random()->id : null,
            'user_id' => User::query()->count() > 0 ? User::query()->get()->random()->id : null,
        ];
    }
}
