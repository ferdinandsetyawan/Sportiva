<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Accounts use fixed local-dev credentials documented in README.md so every teammate can test all three roles.
        $accounts = [
            [
                'name' => 'Admin Sportiva',
                'email' => 'admin@sportiva.test',
                'phone' => '081100000001',
                'role' => User::ROLE_ADMIN,
                'password' => 'password',
            ],
            [
                'name' => 'Staff Pengelola',
                'email' => 'staff@sportiva.test',
                'phone' => '081100000002',
                'role' => User::ROLE_STAFF,
                'password' => 'password',
            ],
            [
                'name' => 'Customer Sportiva',
                'email' => 'customer@sportiva.test',
                'phone' => '081100000003',
                'role' => User::ROLE_CUSTOMER,
                'password' => 'password',
            ],
        ];

        foreach ($accounts as $account) {
            User::withTrashed()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'phone' => $account['phone'],
                    'role' => $account['role'],
                    'password' => Hash::make($account['password']),
                    'email_verified_at' => now(),
                    'deleted_at' => null,
                ]
            );
        }
    }
}
