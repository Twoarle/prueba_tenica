<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Usuario;

class AutenticacionTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_puede_registrarse()
    {
        $response = $this->postJson('/api/auth/registrar', [
            'email' => 'prueba@prueba.com',
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['mensaje', 'usuario', 'token']);

        $this->assertDatabaseHas('usuarios', [
            'email' => 'prueba@prueba.com',
        ]);
    }

    public function test_usuario_puede_iniciar_sesion()
    {
        $usuario = Usuario::create([
            'email' => 'prueba@prueba.com',
            'password' => bcrypt('12345678'),
        ]);

        $response = $this->postJson('/api/auth/iniciar-sesion', [
            'email' => 'prueba@prueba.com',
            'password' => '12345678',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['token', 'tipo_token', 'expira_en']);
    }

    public function test_no_puede_acceder_sin_token()
    {
        $response = $this->getJson('/api/pokemon');

        $response->assertStatus(401);
    }

    public function test_puede_acceder_con_token()
    {
        $usuario = Usuario::create([
            'email' => 'prueba@prueba.com',
            'password' => bcrypt('12345678'),
        ]);

        $token = auth('api')->login($usuario);

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/favoritos');

        $response->assertStatus(200);
    }
}
