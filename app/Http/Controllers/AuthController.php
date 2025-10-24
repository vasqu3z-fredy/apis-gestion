<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Registro
    public function register(Request $request)
    {
        $fields = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $fields['name'],
            'email' => $fields['email'],
            'password' => Hash::make($fields['password']),
        ]);

        // Crea token (expira en 5 min por config sanctum)
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user'  => $user,
            'token' => $token,
            'expires_in_minutes' => config('sanctum.expiration'),
        ], 201);
    }

    // Login
    public function login(Request $request)
    {
        $fields = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $fields['email'])->first();

        if (!$user || !Hash::check($fields['password'], $user->password)) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }

        // Revoca tokens anteriores si lo deseas (opcional para seguridad)
        $user->tokens()->delete();

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user'  => $user,
            'token' => $token,
            'expires_in_minutes' => config('sanctum.expiration'),
        ]);
    }

    // Refresh: crea un token nuevo (si el actual sigue vigente), y revoca el token actual
    public function refresh(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        // Revoca el token actual
        $request->user()->currentAccessToken()?->delete();

        // Emite nuevo token
        $newToken = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'token' => $newToken,
            'expires_in_minutes' => config('sanctum.expiration'),
        ]);
    }

    // Logout: revoca el token actual
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();
        return response()->json(['message' => 'Sesión cerrada']);
    }
}
