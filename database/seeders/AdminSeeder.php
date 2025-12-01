<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create System Admin user
        User::firstOrCreate([
            'email' => 'admin@asset-system.com'
        ], [
            'name' => 'System Administrator',
            'password' => bcrypt('admin123'),
            'role' => 'admin'
        ]);

        $this->command->info('System Admin user created/updated successfully!');
        $this->command->info('Email: admin@asset-system.com');
        $this->command->info('Password: admin123');
        $this->command->info('Role: System Admin');
        $this->command->info('Password length: 8 characters');
    }
}
