<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kepala Dinas
        $kepalaDinas = User::create([
            'nama' => 'Kepala Dinas',
            'email' => 'kadis@mail.com',
            'password' => bcrypt('password'),
            'jabatan' => 'kepala_dinas'
        ]);

        // Kepala Bidang 1
        $kabid1 = User::create([
            'nama' => 'Kepala Bidang 1',
            'email' => 'kabid1@mail.com',
            'password' => bcrypt('password'),
            'jabatan' => 'kepala_bidang',
            'atasan_id' => $kepalaDinas->id
        ]);

        // Kepala Bidang 2
        $kabid2 = User::create([
            'nama' => 'Kepala Bidang 2',
            'email' => 'kabid2@mail.com',
            'password' => bcrypt('password'),
            'jabatan' => 'kepala_bidang',
            'atasan_id' => $kepalaDinas->id
        ]);

        // Staff 1
        User::create([
            'nama' => 'Staff 1',
            'email' => 'staff1@mail.com',
            'password' => bcrypt('password'),
            'jabatan' => 'staff',
            'atasan_id' => $kabid1->id
        ]);

        // Staff 2
        User::create([
            'nama' => 'Staff 2',
            'email' => 'staff2@mail.com',
            'password' => bcrypt('password'),
            'jabatan' => 'staff',
            'atasan_id' => $kabid2->id
        ]);
    }
}
