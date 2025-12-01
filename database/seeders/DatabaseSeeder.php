<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Asset;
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
        // Call individual seeders
        $this->call([
            AdminSeeder::class,
            DeveloperSeeder::class,
        ]);

        // Create a standard user for testing
        $user = User::firstOrCreate([
            'email' => 'user@asset-system.com'
        ], [
            'name' => 'Standard User',
            'password' => bcrypt('user1234'),
            'role' => 'standard_user'
        ]);

        // Create sample assets only if they don't exist
        if (Asset::count() == 0) {
            Asset::create([
                'name' => 'Dell Laptop',
                'type' => 'computer',
                'department' => 'IT',
                'cpu' => 'Intel Core i7-10750H',
                'ram' => '16GB DDR4',
                'storage' => '512GB SSD',
                'gpu' => 'NVIDIA GTX 1650',
                'user_id' => $user->id,
                'status' => 'active'
            ]);

            Asset::create([
                'name' => 'HP Desktop',
                'type' => 'computer',
                'department' => 'ACCOUNTING',
                'cpu' => 'AMD Ryzen 5 3600',
                'ram' => '32GB DDR4',
                'storage' => '1TB SSD',
                'gpu' => 'AMD Radeon RX 580',
                'user_id' => null,
                'status' => 'maintenance'
            ]);

            Asset::create([
                'name' => 'Monitor 27"',
                'type' => 'monitor',
                'department' => 'HR',
                'user_id' => $user->id,
                'status' => 'active'
            ]);
        }
    }
}
