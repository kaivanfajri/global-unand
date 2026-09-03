<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tanggal_dilaksanakan' => fake()->dateTimeBetween('now', '+1 years'),
            'pelaksana' => fake()->name(),
            'judul' => fake()->text(),
            'slug' => fake()->slug(),
            'deskripsi' => fake()->text(),
            'konten' => fake()->realText(),
            'thumbnail' => fake()->imageUrl(),
            'dilihat' => fake()->randomNumber(),
        ];
    }
}
