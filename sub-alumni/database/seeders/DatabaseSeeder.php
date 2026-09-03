<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\{
    Admin,
    Configuration,
    Event,
    Merchandise,
    News,
    StorySuccess,
    User,
    Wakaf
};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Configuration::factory(1)->create();
        // Event::factory(20)->create();
        // StorySuccess::factory(20)->create();
        // News::factory(20)->create();
        // Merchandise::factory(20)->create();
        Wakaf::factory()->count(20)->create();

        // Create superuser account
        // User::create([
        //     "roles" => "admin",
        //     "mahasiswa_id" => 0,
        //     "admin_id" => 1,
        //     "email" => "superadmin@unand.ac.id",
        //     "username" => "superadmin",
        //     "email_verified_at" => null,
        //     "password" => "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi", // password
        //     "is_superadmin" => 1,
        // ]);

        Admin::create([
            "jenis_kelamin" => "Laki-laki",
            "foto" => null,
            "nama_lengkap" => "Superadmin",
            "telp" => "-",
            "email" => "superadmin@unand.ac.id",
            "fakultas" => "",
        ]);

        $permission_names = [
            'statistik'     => 'view_statistik',
            'mahasiswa'     => 'manage_mahasiswa',
            'profile'       => 'modify_profile',
            'struktur'      => 'manage_organization_chart',
            'event'         => 'manage_event',
            'merchandise'   => 'manage_shop',
            'wakaf'         => 'manage_wakaf',
            'storysuccess'  => 'manage_story_success',
            'download'      => 'manage_download_menu',
            'loker'         => 'manage_lowongan_kerja',
            'fakultas'      => 'manage_fakultas',
            'programstudi'  => 'manage_program_study',
            'emailblasting' => 'email_blasting',
            'config'        => 'modify_configuration',
        ];

        foreach ($permission_names as $key => $value) {
            DB::table('admin_permissions')->insert([
                'permissions_name' => $value,
            ]);
        }
    }
}
