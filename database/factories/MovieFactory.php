<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Movie>
 */
class MovieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = \App\Models\Movie::class;
    public function definition(): array
    {
        return [
            'movie_name' => $this->faker->sentence(3),
            'movie_description' => $this->faker->paragraph,
            'movie_gener' => $this->faker->word,
        ];
    }
}