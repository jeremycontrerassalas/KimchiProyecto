<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@kimchifoods.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin123'),
                'role' => 1,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'usuario@kimchifoods.com'],
            [
                'name' => 'Usuario Prueba',
                'password' => Hash::make('usuario123'),
                'role' => 0,
            ]
        );
    }
}
