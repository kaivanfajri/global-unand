<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Mahasiswa>
 */
class MahasiswaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = \App\Models\Mahasiswa::class;
    public function definition(): array
    {

        return [
            'activity_point' => $this->faker->numberBetween(0, 1000),
            'foto' => $this->faker->imageUrl(640, 480, 'people', true, 'Faker'),
            'nama_lengkap' => $this->faker->name,
            'nim' => $this->faker->unique()->numerify('##########'), // 10 digit random number
            'telp' => $this->faker->phoneNumber,
            'email' => $this->faker->unique()->safeEmail,
            'jabatan' => $this->faker->jobTitle,
            'nama_perusahaan' => $this->faker->company,
            'telp_perusahaan' => $this->faker->phoneNumber,
            'email_perusahaan' => $this->faker->companyEmail,
            'alamat_perusahaan' => $this->faker->address,
            'alamat' => $this->faker->address,
            'tahun_masuk' => $this->faker->year,
            'tahun_lulus' => $this->faker->year,
            'fakultas' => $this->faker->word,
            'program_studi' => $this->faker->word,
            'pekerjaan' => $this->faker->jobTitle,
            'hobi' => $this->faker->word,
            'ijazah' => $this->faker->word,
            'verified' => $this->faker->boolean,
        ];
    }
}
