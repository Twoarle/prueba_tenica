<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Usuario;
use App\Models\Favorito;

class FavoritosTest extends TestCase
{
    use RefreshDatabase;

    private function crear_usuario_autenticado()
    {
        $usuario = Usuario::create([
            'email' => 'test@test.com',
            'password' => bcrypt('password123'),
        ]);

        $token = auth('api')->login($usuario);
        return [$usuario, $token];
    }

    public function test_puede_crear_favorito()
    {
        [$usuario, $token] = $this->crear_usuario_autenticado();

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/favoritos', [
                'id_externo' => '25',
                'tipo' => 'pokemon',
                'nombre' => 'pikachu',
                'datos' => ['id' => 25, 'nombre' => 'pikachu'],
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['mensaje', 'favorito']);

        $this->assertDatabaseHas('favoritos', [
            'id_usuario' => $usuario->id,
            'id_externo' => '25',
            'tipo' => 'pokemon',
        ]);
    }

    public function test_puede_listar_favoritos()
    {
        [$usuario, $token] = $this->crear_usuario_autenticado();

        Favorito::create([
            'id_usuario' => $usuario->id,
            'id_externo' => '25',
            'tipo' => 'pokemon',
            'nombre' => 'pikachu',
            'datos' => ['id' => 25],
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/favoritos');

        $response->assertStatus(200)
            ->assertJsonStructure(['favoritos', 'total'])
            ->assertJsonCount(1, 'favoritos');
    }

    public function test_puede_eliminar_favorito()
    {
        [$usuario, $token] = $this->crear_usuario_autenticado();

        Favorito::create([
            'id_usuario' => $usuario->id,
            'id_externo' => '25',
            'tipo' => 'pokemon',
            'nombre' => 'pikachu',
            'datos' => ['id' => 25],
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson('/api/favoritos/25');

        $response->assertStatus(200);

        $this->assertDatabaseMissing('favoritos', [
            'id_usuario' => $usuario->id,
            'id_externo' => '25',
        ]);
    }

    public function test_no_puede_duplicar_favorito()
    {
        [$usuario, $token] = $this->crear_usuario_autenticado();

        $datos_favorito = [
            'id_externo' => '25',
            'tipo' => 'pokemon',
            'nombre' => 'pikachu',
            'datos' => ['id' => 25],
        ];

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/favoritos', $datos_favorito);

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/favoritos', $datos_favorito);

        $response->assertStatus(409);
    }
}
