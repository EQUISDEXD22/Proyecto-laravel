<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\movie;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
       //Acuerdate que aqui esta la contraseña default
        User::factory()->create([
            'name' => 'admin2',
            'email' => 'admin2@admin.com',
            'password' => bcrypt('1234'),
            'role' => 'admin',
        ]);

        $this->call([UserSeeder::class, SeederMovies::class]);
    }
}
