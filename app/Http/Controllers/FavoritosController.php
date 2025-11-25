<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuardarFavoritoRequest;
use App\Models\Favorito;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoritosController extends Controller
{
    // Lista todos los favoritos del usuario
    public function index(): JsonResponse
    {
        $usuario = auth('api')->user();

        $favoritos = Favorito::where('id_usuario', $usuario->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'favoritos' => $favoritos,
            'total' => $favoritos->count(),
        ]);
    }

    // Guarda un nuevo favorito
    public function guardar(GuardarFavoritoRequest $request): JsonResponse
    {
        $usuario = auth('api')->user();

        try {
            $favorito = Favorito::create([
                'id_usuario' => $usuario->id,
                'id_externo' => $request->id_externo,
                'tipo' => $request->tipo,
                'nombre' => $request->nombre,
                'datos' => $request->datos,
            ]);

            return response()->json([
                'mensaje' => 'Favorito agregado exitosamente',
                'favorito' => $favorito,
            ], 201);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->errorInfo[1] == 1062) {
                return response()->json([
                    'error' => 'Este pokemon ya esta en tus favoritos',
                ], 409);
            }

            return response()->json([
                'error' => 'Error al guardar favorito',
            ], 500);
        }
    }

    // Elimina un favorito
    public function eliminar($id_externo): JsonResponse
    {
        $usuario = auth('api')->user();

        $favorito = Favorito::where('id_usuario', $usuario->id)
            ->where('id_externo', $id_externo)
            ->first();

        if (!$favorito) {
            return response()->json([
                'error' => 'Favorito no encontrado',
            ], 404);
        }

        $favorito->delete();

        return response()->json([
            'mensaje' => 'Favorito eliminado exitosamente',
        ]);
    }

    // Agrega o elimina un favorito
    public function editar(Request $request): JsonResponse
    {
        $request->validate([
            'id_externo' => 'required|string',
            'tipo' => 'required|string|in:pokemon',
            'nombre' => 'sometimes|string',
            'datos' => 'sometimes|array',
        ]);

        $usuario = auth('api')->user();

        $favorito = Favorito::where('id_usuario', $usuario->id)
            ->where('id_externo', $request->id_externo)
            ->where('tipo', $request->tipo)
            ->first();

        if ($favorito) {
            $favorito->delete();

            return response()->json([
                'mensaje' => 'Favorito eliminado',
                'accion' => 'eliminado',
            ]);
        } else {
            $favorito = Favorito::create([
                'id_usuario' => $usuario->id,
                'id_externo' => $request->id_externo,
                'tipo' => $request->tipo,
                'nombre' => $request->nombre ?? '',
                'datos' => $request->datos ?? [],
            ]);

            return response()->json([
                'mensaje' => 'Favorito agregado',
                'accion' => 'agregado',
                'favorito' => $favorito,
            ], 201);
        }
    }
}
