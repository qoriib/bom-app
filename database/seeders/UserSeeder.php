<?php

namespace Database\Seeders;

use App\Enums\UserRole;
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
        $users = [
            [
                'name' => 'Requester BoM (PPIC)',
                'email' => 'requester@bomapp.test',
                'password' => Hash::make('password123'),
                'role' => UserRole::Requester,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'PPIC Specialist 2',
                'email' => 'ppic2@bomapp.test',
                'password' => Hash::make('password123'),
                'role' => UserRole::Requester,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Reviewer BoM (PP & Exim)',
                'email' => 'reviewer@bomapp.test',
                'password' => Hash::make('password123'),
                'role' => UserRole::Reviewer,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Approver BoM (Head of SC)',
                'email' => 'approver@bomapp.test',
                'password' => Hash::make('password123'),
                'role' => UserRole::Approver,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Admin Sistem SAP',
                'email' => 'admin@bomapp.test',
                'password' => Hash::make('password123'),
                'role' => UserRole::Administrator,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'User Nonaktif',
                'email' => 'inactive@bomapp.test',
                'password' => Hash::make('password123'),
                'role' => UserRole::Requester,
                'is_active' => false,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}
