<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DeveloperSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Developer user
        User::firstOrCreate([
            'email' => 'developer@asset-system.com'
        ], [
            'name' => 'System Developer',
            'password' => bcrypt('dev12345'),
            'role' => 'developer'
        ]);

        $this->command->info('Developer user created/updated successfully!');
        $this->command->info('Email: developer@asset-system.com');
        $this->command->info('Password: dev12345');
        $this->command->info('Role: Developer');
        $this->command->info('Password length: 8 characters');
    }
}
