<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        DB::table('users')->insert([
            'name' => 'M. Suhairie',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin'),
        ]);

        DB::table('kategoris')->insert([
            'nama_kategori' => 'Barang',
        ]);

        DB::table('kategoris')->insert([
            'nama_kategori' => 'Jasa',
        ]);

        DB::table('settings')->insert([
            'alamat' => 'Padang',
            'maps' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6295.553177154087!2d100.36225375331897!3d-0.9573157006792474!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd4b95bb4a696ff%3A0xccf9ee9bc5bf0d8e!2sPondok%20Steak%20Waroenk%20Enjoy!5e1!3m2!1sid!2sid!4v1695711148754!5m2!1sid!2sid',
            'phone' => '+6282285409077',
            'email' => 'unand@gmail.com',
            'instagram' => '@unand78',
            'facebook' => 'unand',
            'whatsapp' => '+6282285409077',
            'youtube' => 'Unand',
        ]);
    }
}
