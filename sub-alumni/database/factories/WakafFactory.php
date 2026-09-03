<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Wakaf>
 */
class WakafFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => $this->faker->name,
            'instansi' => $this->faker->company,
            'nominal_wakaf' => $this->faker->numberBetween(10000, 1000000),
            'mahasiswa_id' => $this->faker->numberBetween(1, 10),
            'foto' => $this->faker->imageUrl(640, 480, 'people'),
        ];
    }
}
