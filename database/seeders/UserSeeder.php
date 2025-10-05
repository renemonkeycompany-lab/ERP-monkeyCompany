<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuário Administrador
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Administrador',
                'cpf' => '111.111.111-11',
                'password' => Hash::make('123456'),
                'role' => 'Administrador',
                'avatar' => null,
                'is_active' => true,
                'is_blocked' => false,
                'blocked_at' => null,
                'block_reason' => null
            ]
        );

        // Usuário Padrão
        User::updateOrCreate(
            ['email' => 'user@user.com'],
            [
                'name' => 'Usuário Padrão',
                'cpf' => '222.222.222-22',
                'password' => Hash::make('123456'),
                'role' => 'Usuário',
                'avatar' => null,
                'is_active' => true,
                'is_blocked' => false,
                'blocked_at' => null,
                'block_reason' => null
            ]
        );
    }
}
