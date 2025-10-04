<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->unique()->sentence,
            'content' => $this->faker->paragraph,
            'slug' => $this->faker->unique()->slug,
            'image' => $this->faker->imageUrl(),
            'author_id' => Author::factory(),
            'category_id' => Category::factory(),
        ];
    }
}
