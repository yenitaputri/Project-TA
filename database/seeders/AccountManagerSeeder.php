<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AccountManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'email' => 'yenitaputridua@gmail.com',
                'password' => Hash::make('PasswordAM1!'),
            ],
            [
                'email' => 'pemdaper2024@gmail.com',
                'password' => Hash::make('PasswordAM2!'),
            ],
            [
                'email' => 'AMTelkom3@gmail.com',
                'password' => Hash::make('PasswordAM3!'),
            ],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                ['password' => $u['password']]
            );
        }
    }
}
