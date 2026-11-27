<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Enseignant Test',
                'email'    => 'teacher@test.com',
                'password' => Hash::make('password123'),
                'role'     => 'teacher',
            ],
            [
                'name'     => 'Administrateur Test',
                'email'    => 'admin@test.com',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
            ],
            [
                'name'     => 'Directeur Test',
                'email'    => 'director@test.com',
                'password' => Hash::make('password123'),
                'role'     => 'director',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(['email' => $data['email']], $data);
        }
    }
}
