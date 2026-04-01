<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $admins = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@example.com',
                'password' => Hash::make('password123'),
                'role' => 'Super Admin',
            ],
            [
                'name' => 'Ops Admin',
                'email' => 'opsadmin@example.com',
                'password' => Hash::make('password123'),
                'role' => 'Ops Admin',
            ],
            [
                'name' => 'Reviewer',
                'email' => 'reviewer@example.com',
                'password' => Hash::make('password123'),
                'role' => 'Reviewer',
            ],
            [
                'name' => 'Finance',
                'email' => 'finance@example.com',
                'password' => Hash::make('password123'),
                'role' => 'Finance',
            ],
            [
                'name' => 'Support',
                'email' => 'support@example.com',
                'password' => Hash::make('password123'),
                'role' => 'Support',
            ],
            [
                'name' => 'Account Manager',
                'email' => 'accountmanager@example.com',
                'password' => Hash::make('password123'),
                'role' => 'Account Manager',
            ],
            [
                'name' => 'Mediator Manager',
                'email' => 'mediatormanager@example.com',
                'password' => Hash::make('password123'),
                'role' => 'Mediator Manager',
            ],
        ];

        foreach ($admins as $admin) {
            Admin::create($admin);
        }
    }
}
