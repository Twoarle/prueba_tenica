<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class PokemonService
{
    protected $base_url;
    protected $cache_ttl;

    public function __construct()
    {
        $this->base_url = config('services.pokeapi.url', 'https://pokeapi.co/api/v2');
        $this->cache_ttl = 900;
    }

    public function obtener_pokemon($pagina = 1, $limite = 20)
    {
        $offset = ($pagina - 1) * $limite;
        $cache_key = "pokemon_lista_{$pagina}_{$limite}";

        return Cache::remember($cache_key, $this->cache_ttl, function () use ($limite, $offset) {
            try {
                $response = Http::timeout(10)->get("{$this->base_url}/pokemon", [
                    'limit' => $limite,
                    'offset' => $offset,
                ]);

                if ($response->failed()) {
                    throw new \Exception('Error al obtener pokemon de PokeAPI');
                }

                $data = $response->json();

                $pokemon_detallado = collect($data['results'])->map(function ($pokemon) {
                    return $this->obtener_detalle_pokemon_por_url($pokemon['url']);
                });

                return [
                    'datos' => $pokemon_detallado,
                    'total' => $data['count'],
                    'siguiente' => $data['next'],
                    'anterior' => $data['previous'],
                ];
            } catch (\Exception $e) {
                throw new \Exception('No se pudo conectar con PokeAPI: ' . $e->getMessage());
            }
        });
    }

    public function obtener_detalle_pokemon($id_o_nombre)
    {
        $cache_key = "pokemon_detalle_{$id_o_nombre}";

        return Cache::remember($cache_key, $this->cache_ttl, function () use ($id_o_nombre) {
            try {
                $response = Http::timeout(10)->get("{$this->base_url}/pokemon/{$id_o_nombre}");

                if ($response->failed()) {
                    throw new \Exception('Pokemon no encontrado');
                }

                $pokemon = $response->json();
                return $this->normalizar_datos($pokemon);
            } catch (\Exception $e) {
                throw new \Exception('Error al obtener detalle del pokemon: ' . $e->getMessage());
            }
        });
    }

    protected function obtener_detalle_pokemon_por_url($url)
    {
        $cache_key = "pokemon_url_" . md5($url);

        return Cache::remember($cache_key, $this->cache_ttl, function () use ($url) {
            try {
                $response = Http::timeout(10)->get($url);

                if ($response->failed()) {
                    return null;
                }

                $pokemon = $response->json();
                return $this->normalizar_datos($pokemon);
            } catch (\Exception $e) {
                return null;
            }
        });
    }

    public function normalizar_datos($pokemon)
    {
        return [
            'id' => $pokemon['id'],
            'nombre' => $pokemon['name'],
            'altura' => $pokemon['height'],
            'peso' => $pokemon['weight'],
            'tipos' => collect($pokemon['types'])->map(fn($t) => $t['type']['name'])->toArray(),
            'sprite_frontal' => $pokemon['sprites']['front_default'] ?? null,
            'sprite_shiny' => $pokemon['sprites']['front_shiny'] ?? null,
            'estadisticas' => collect($pokemon['stats'])->mapWithKeys(function ($stat) {
                return [$stat['stat']['name'] => $stat['base_stat']];
            })->toArray(),
        ];
    }
}
