<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Membuat Admin
        User::updateOrCreate(
            ['email' => 'admin@lotus.com'],
            [
                'name' => 'Admin Lotus',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Membuat User1
        User::updateOrCreate(
            ['email' => 'alpha@gmail.com'],
            [
                'name' => 'Alpha Autumn',
                'password' => Hash::make('password'),
                'phone' => '083831323334',
                'address' => 'Jl. Merdeka Lk. 1',
            ]
        );

        // Membuat User2
        User::updateOrCreate(
            ['email' => 'beta@gmail.com'],
            [
                'name' => 'Beta Backbond',
                'password' => Hash::make('password'),
                'phone' => '083831323334',
                'address' => 'Jl. Pahlawan Lk. 4',
            ]
        );
    }
}
