<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\News>
 */
class NewsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tanggal_publish' => fake()->dateTimeBetween('-3 years', 'now'),
            'penulis' => fake()->name(),
            'judul' => fake()->text(),
            'slug' => fake()->slug(),
            'konten' => fake()->realText(),
            'thumbnail' => fake()->imageUrl(),
            'dilihat' => fake()->randomNumber(),
        ];
    }
}
