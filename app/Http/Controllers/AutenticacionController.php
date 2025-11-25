<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrarRequest;
use App\Http\Requests\IniciarSesionRequest;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AutenticacionController extends Controller
{
    // Registra un nuevo usuario y retorna un token JWT
    public function registrar(RegistrarRequest $request): JsonResponse
    {
        $usuario = Usuario::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = JWTAuth::fromUser($usuario);

        return response()->json([
            'mensaje' => 'Usuario registrado exitosamente',
            'usuario' => $usuario,
            'token' => $token,
        ], 201);
    }

    public function iniciar_sesion(IniciarSesionRequest $request): JsonResponse
    {
        $credenciales = $request->only('email', 'password');

        if (!$token = JWTAuth::attempt($credenciales)) {
            return response()->json([
                'error' => 'Credenciales invalidas'
            ], 401);
        }

        return response()->json([
            'token' => $token,
            'tipo_token' => 'bearer',
            'expira_en' => config('jwt.ttl') * 60,
        ]);
    }

    public function cerrar_sesion(): JsonResponse
    {
        JWTAuth::invalidate(JWTAuth::getToken());

        return response()->json([
            'mensaje' => 'Sesion cerrada exitosamente'
        ]);
    }

    // Actualiza el token JWT para extender la sesion
    public function refrescar(): JsonResponse
    {
        $token = JWTAuth::refresh(JWTAuth::getToken());

        return response()->json([
            'token' => $token,
            'tipo_token' => 'bearer',
            'expira_en' => config('jwt.ttl') * 60,
        ]);
    }

    // Retorna la informacion del usuario autenticado
    public function yo(): JsonResponse
    {
        $usuario = auth('api')->user();

        return response()->json([
            'usuario' => $usuario
        ]);
    }
}
