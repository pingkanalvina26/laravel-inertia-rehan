<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        return [
            'title' => rtrim(fake()->sentence(6), '.'),
            'content' => implode("\n\n", fake()->paragraphs(fake()->numberBetween(3, 5))),
        ];
    }
}
