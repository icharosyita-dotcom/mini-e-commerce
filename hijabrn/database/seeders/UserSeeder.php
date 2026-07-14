<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'icharosyita@gmail.com'],
            [
                'name'     => 'Icha Rosyita',
                'phone'    => '08123456789',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'ifana@gmail.com'],
            [
                'name'     => 'Ifana',
                'phone'    => '08234567890',
                'password' => Hash::make('password123'),
                'role'     => 'user',
            ]
        );

        User::firstOrCreate(
            ['email' => 'salsabila@gmail.com'],
            [
                'name'     => 'Salsabila',
                'phone'    => '08345678901',
                'password' => Hash::make('password123'),
                'role'     => 'user',
            ]
        );
    }
}
