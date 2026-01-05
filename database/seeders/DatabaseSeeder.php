<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Departemen;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create users if they don't exist
        if (!User::where('email', 'admin@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]);
        }

        if (!User::where('email', 'user@example.com')->exists()) {
            User::factory()->create([
                'name' => 'User',
                'email' => 'user@example.com',
                'password' => bcrypt('password'),
                'role' => 'user',
            ]);
        }

        // Seed Departemen
        $departemens = [
            ['ID_DEPARTEMEN' => 1, 'NAMA_DEPARTEMEN' => 'IT'],
            ['ID_DEPARTEMEN' => 2, 'NAMA_DEPARTEMEN' => 'HR'],
            ['ID_DEPARTEMEN' => 3, 'NAMA_DEPARTEMEN' => 'Finance'],
            ['ID_DEPARTEMEN' => 4, 'NAMA_DEPARTEMEN' => 'Marketing'],
            ['ID_DEPARTEMEN' => 5, 'NAMA_DEPARTEMEN' => 'Operations'],
        ];

        foreach ($departemens as $dept) {
            Departemen::firstOrCreate(
                ['ID_DEPARTEMEN' => $dept['ID_DEPARTEMEN']], 
                $dept
            );
        }
    }
}
