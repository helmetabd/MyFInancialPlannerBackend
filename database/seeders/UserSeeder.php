<?php

namespace Database\Seeders;

use App\Models\User;
use Hash;
use Illuminate\Database\Seeder;
use Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            [
                'name' => 'Hilmi Abdurrahim',
                'email' => 'hilmiabdurrahim@gmail.com',
                'role_id' => 1,
            ],
            [
                'password' => Hash::make('Sshd_1234'),
                'remember_token' => Str::random(10),
            ]
        );
    }
}
