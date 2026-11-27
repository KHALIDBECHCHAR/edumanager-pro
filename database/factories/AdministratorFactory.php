<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AdministratorFactory extends Factory
{
    public function definition(): array
    {
        // Not used directly — all 3 admins are seeded manually with fixed data
        return [
            'name'       => 'Administrateur',
            'email'      => 'admin@ecole.ma',
            'phone'      => '0600000000',
            'role'       => 'Directeur',
            'department' => 'Direction Générale',
            'image'      => 'default-admin.png',
        ];
    }
}
