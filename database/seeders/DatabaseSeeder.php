<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::updateOrCreate(
            ['email' => 'siswa@example.com'],
            [
                'name' => 'Siswa Indonesia',
                'password' => Hash::make('password123'),
                'role' => 'STUDENT',
                'image' => null,
                'nisn' => '1234567890',
                'kelas' => 'X',
                'jurusan' => 'Rekayasa Perangkat Lunak',
                'offering' => 'A',
                'nidn' => null,
                'mapel' => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'guru@example.com'],
            [
                'name' => 'Guru Indonesia',
                'password' => Hash::make('password123'),
                'role' => 'TEACHER',
                'image' => null,
                'nisn' => null,
                'jurusan' => null,
                'offering' => null,
                'nidn' => '0012345678',
                'mapel' => 'Pemrograman Web',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'ADMINISTRATOR',
                'image' => null,
                'nisn' => null,
                'jurusan' => null,
                'offering' => null,
                'nidn' => null,
                'mapel' => null,
            ]
        );
    }
}
