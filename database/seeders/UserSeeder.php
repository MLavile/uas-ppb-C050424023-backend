<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'      => 'Administrator',
            'email'     => 'admin@seminar.ac.id',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'is_active' => true,
        ]);

        // Panitia
        $panitiaData = [
            ['name' => 'Panitia Teknologi',  'email' => 'panitia.tekno@seminar.ac.id'],
            ['name' => 'Panitia Bisnis',     'email' => 'panitia.bisnis@seminar.ac.id'],
            ['name' => 'Panitia Kesehatan',  'email' => 'panitia.kesehatan@seminar.ac.id'],
        ];

        foreach ($panitiaData as $p) {
            User::create([
                'name'      => $p['name'],
                'email'     => $p['email'],
                'password'  => Hash::make('password'),
                'role'      => 'panitia',
                'is_active' => true,
            ]);
        }

        // Mahasiswa
        $mahasiswaData = [
            ['name' => 'Budi Santoso',    'email' => 'budi@student.ac.id',   'nim' => '2021001001'],
            ['name' => 'Siti Rahayu',     'email' => 'siti@student.ac.id',   'nim' => '2021001002'],
            ['name' => 'Andi Pratama',    'email' => 'andi@student.ac.id',   'nim' => '2021001003'],
            ['name' => 'Dewi Kusuma',     'email' => 'dewi@student.ac.id',   'nim' => '2021001004'],
            ['name' => 'Rizki Hidayat',   'email' => 'rizki@student.ac.id',  'nim' => '2021001005'],
            ['name' => 'Fatimah Zahra',   'email' => 'fatimah@student.ac.id','nim' => '2021001006'],
            ['name' => 'Muhammad Arif',   'email' => 'arif@student.ac.id',   'nim' => '2021001007'],
            ['name' => 'Nur Halimah',     'email' => 'halimah@student.ac.id','nim' => '2021001008'],
            ['name' => 'Ahmad Faisal',    'email' => 'faisal@student.ac.id', 'nim' => '2021001009'],
            ['name' => 'Indah Permata',   'email' => 'indah@student.ac.id',  'nim' => '2021001010'],
        ];

        foreach ($mahasiswaData as $m) {
            User::create([
                'name'      => $m['name'],
                'email'     => $m['email'],
                'password'  => Hash::make('password'),
                'role'      => 'mahasiswa',
                'nim'       => $m['nim'],
                'phone'     => '081234567' . substr($m['nim'], -3),
                'is_active' => true,
            ]);
        }

        $this->command->info('✅ Users seeded: 1 admin, 3 panitia, 10 mahasiswa');
    }
}
