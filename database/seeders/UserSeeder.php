<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Akun admin
        User::updateOrCreate(
            ['email' => 'admin@kampus.test'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('Admin#12345'),
                'role'     => 'admin',
            ]
        );

        // Dua akun peer counselor (konselor sebaya)
        foreach ([1, 2] as $i) {
            User::updateOrCreate(
                ['email' => "konselor{$i}@kampus.test"],
                [
                    'name'     => "Konselor Sebaya {$i}",
                    'password' => Hash::make('Konselor#12345'),
                    'role'     => 'konselor',
                    'jurusan'  => 'Psikologi',
                ]
            );
        }
    }
}