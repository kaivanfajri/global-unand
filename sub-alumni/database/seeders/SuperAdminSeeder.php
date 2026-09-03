<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Creates a SuperAdmin account for testing impersonate and other admin features.
     * 
     * Usage: php artisan db:seed --class=SuperAdminSeeder
     */
    public function run(): void
    {
        // Check if admin already exists
        $existingAdmin = Admin::where('email', 'superadmin@unand.ac.id')->first();
        
        if ($existingAdmin) {
            $this->command->info('Admin record already exists, skipping admin creation...');
            $adminId = $existingAdmin->id;
        } else {
            // Create Admin record first
            $admin = Admin::create([
                'jenis_kelamin' => 'Laki-laki',
                'foto' => null,
                'nama_lengkap' => 'Super Administrator',
                'telp' => '-',
                'email' => 'superadmin@unand.ac.id',
                'fakultas' => '',
            ]);
            $adminId = $admin->id;
            $this->command->info('Admin record created with ID: ' . $adminId);
        }

        // Check if user already exists
        $existingUser = User::where('username', 'superadmin')->first();
        
        if ($existingUser) {
            // Update existing user to be superadmin
            $existingUser->update([
                'is_superadmin' => true,
                'admin_id' => $adminId,
            ]);
            $this->command->info('Existing user updated to SuperAdmin.');
        } else {
            // Create User record with SuperAdmin privileges
            User::create([
                'roles' => 'admin',
                'mahasiswa_id' => null,
                'admin_id' => $adminId,
                'email' => 'superadmin@unand.ac.id',
                'username' => 'superadmin',
                'email_verified_at' => now(),
                'password' => Hash::make('superadmin'), // password: superadmin
                'is_superadmin' => true,
            ]);
            $this->command->info('SuperAdmin user created successfully!');
        }

        $this->command->info('');
        $this->command->info('========================================');
        $this->command->info('SuperAdmin Account Created:');
        $this->command->info('  Username: superadmin');
        $this->command->info('  Password: superadmin');
        $this->command->info('  is_superadmin: true');
        $this->command->info('========================================');
    }
}
