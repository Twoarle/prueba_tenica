<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuarioPruebaSeeder extends Seeder
{
    public function run(): void
    {
        Usuario::create([
            'email' => 'prueba@prueba.com',
            'password' => Hash::make('123'),
        ]);
    }
}
