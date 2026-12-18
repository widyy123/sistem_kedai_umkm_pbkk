<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            [
                'name' => 'Widya Rustri Pratiwi',
                'email' => 'pratiwiiwidya116@gmail.com',
                'password' => 'W123456',
                'role' => 'admin',
            ],
            [
                'name' => 'Aisyah Azzahra',
                'email' => 'aisyahazzahra@gmail.com',
                'password' => 'A1234567',
                'role' => 'admin',
            ],
            [
                'name' => 'Afifah Chairunnisya',
                'email' => 'afifahchairunnisya@gmail.com',
                'password' => 'F12345678',
                'role' => 'admin',
            ],
        ];

        foreach ($admins as $admin) {
            User::updateOrCreate(
                ['email' => $admin['email']],
                [
                    'name' => $admin['name'],
                    'password' => Hash::make($admin['password']),
                    'role' => $admin['role'],
                ]
            );
        }

        $this->call(MenuSeeder::class);
    }
}