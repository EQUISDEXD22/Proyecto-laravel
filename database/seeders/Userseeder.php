<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Userseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'admin',
            'email' => 'admin@admin.com',
            'password' => bcrypt('1234'), //cambiada a una contraseña mas facil
            'role' => 'admin',
        ]);
        \App\Models\User::create([
            'name' => 'usuario',
            'email' => 'usuario@usuario.com',
            'password' => bcrypt('1234'),
            'role' => 'user',
        ]);
    }
}
