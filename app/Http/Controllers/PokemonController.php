<?php

namespace App\Http\Controllers;

use App\Services\PokemonService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PokemonController extends Controller
{
    protected $pokemon_service;

    public function __construct(PokemonService $pokemon_service)
    {
        $this->pokemon_service = $pokemon_service;
    }

    // Obtiene listado paginado de pokemon desde PokeAPI
    public function index(Request $request): JsonResponse
    {
        $pagina = $request->query('pagina', 1);
        $limite = $request->query('limite', 20);

        try {
            $resultado = $this->pokemon_service->obtener_pokemon($pagina, $limite);

            $total_paginas = ceil($resultado['total'] / $limite);

            return response()->json([
                'datos' => $resultado['datos'],
                'total' => $resultado['total'],
                'pagina_actual' => (int) $pagina,
                'limite' => (int) $limite,
                'total_paginas' => $total_paginas,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al obtener pokemon',
                'mensaje' => $e->getMessage(),
            ], 500);
        }
    }

    // Obtiene detalle de un pokemon especifico por id
    public function mostrar($id): JsonResponse
    {
        try {
            $pokemon = $this->pokemon_service->obtener_detalle_pokemon($id);

            return response()->json([
                'datos' => $pokemon,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Pokemon no encontrado',
                'mensaje' => $e->getMessage(),
            ], 404);
        }
    }
}
