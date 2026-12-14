<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'nom' => 'simple_user',
                'description' => 'Simple User - Accès en lecture et consultation des données',
            ],
            [
                'nom' => 'manager',
                'description' => 'Manager - Gestion et validation des jeux de données et partenaires',
            ],
            [
                'nom' => 'admin',
                'description' => 'Admin - Accès complet et administration du portail',
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['nom' => $role['nom']],
                ['description' => $role['description']]
            );
        }
    }
}
