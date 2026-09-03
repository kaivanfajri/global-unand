<?php

namespace Database\Factories;

use App\Models\Fakultas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Fakultas>
 */
class FakultasFactory extends Factory
{
    protected $model = Fakultas::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Teknik',
                'Kedokteran',
                'Ekonomi dan Bisnis',
                'Hukum',
                'Pertanian',
                'MIPA',
                'Kedokteran Gigi',
                'Ilmu Sosial dan Ilmu Politik',
                'Peternakan',
                'Keperawatan',
                'Ilmu Budaya',
                'Teknologi Pertanian',
                'Teknologi Informasi',
                'Kesehatan Masyarakat',
                'Farmasi',
                'Pasca Sarjana',
            ]),
        ];
    }
}
