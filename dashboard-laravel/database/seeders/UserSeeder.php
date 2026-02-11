<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@infopress.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('12345678'),
                'company_name' => 'InfoPress Inc',
                'subscription_plan' => 'enterprise',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'pro@infopress.com'],
            [
                'name' => 'Pro User',
                'password' => Hash::make('password'),
                'company_name' => 'Pro Graphics',
                'subscription_plan' => 'pro',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'free@infopress.com'],
            [
                'name' => 'Free User',
                'password' => Hash::make('password'),
                'subscription_plan' => 'free',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'verify@infopress.com'],
            [
                'name' => 'Verification User',
                'password' => Hash::make('password'),
                'subscription_plan' => 'free',
                'is_active' => true,
            ]
        );
    }
}
