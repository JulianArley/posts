<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'content' => fake()->paragraph(), 
            'name' => fake()->sentence(), 
            'is_important' => fake()->boolean(50), 
            'category_id' => \App\Models\Category::factory(), 
            'user_id' => \App\Models\User::factory(), 
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (\App\Models\Post $post) {
            \App\Models\Image::factory()->count(2)->create([
                'imageable_id' => $post->id,
                'imageable_type' => \App\Models\Post::class,
            ]);
        });
    }
}
