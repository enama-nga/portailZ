<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // 1. Seed roles and partenaires first so foreign keys exist
        $this->call([
            RoleSeeder::class,
            PartenaireSeeder::class,
        ]);

        // 2. Create the exact Franklin Eddy record safely
        if (! User::where('email', 'franklin_eddy@ymail.com')->exists()) {
            User::factory()->franklinEddy()->create();
        }
    }
}
