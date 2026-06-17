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
            ['email' => 'organizador@passaporte.io'],
            [
                'name' => 'Organizador Demo',
                'password' => Hash::make('senha123'),
                'role' => User::ROLE_ORGANIZER,
            ]
        );

        User::firstOrCreate(
            ['email' => 'participante@passaporte.io'],
            [
                'name' => 'Participante Demo',
                'password' => Hash::make('senha123'),
                'role' => User::ROLE_PARTICIPANT,
            ]
        );
    }
}
