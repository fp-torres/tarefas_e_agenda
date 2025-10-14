<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // 🔹 Registrar novo usuário
    public function register(Request $request)
    {
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);
      
      
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'message' => 'Usuário registrado com sucesso!',
            'user' => $user,
        ], 201);
        
    }

    // 🔹 Login do usuário
 public function login(Request $request)
{
    // 🔹 Primeiro valida os campos obrigatórios
    $request->validate([
        'email' => 'required|string|email',
        'password' => 'required|string',
    ]);

    // 🔹 Depois busca o usuário
    $user = User::where('email', $request->email)->first();

    // 🔹 Valida credenciais incorretas
    if (!$user || !Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['As credenciais estão incorretas.'],
        ]);
    }

    // 🔹 Cria o token (Laravel Sanctum)
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'message' => 'Login realizado com sucesso!',
        'token' => $token,
        'user' => $user,
    ]);
}


    // 🔹 Logout
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Logout realizado com sucesso.',
        ]);
    }

    // 🔹 Perfil do usuário logado
    public function profile(Request $request)
    {
        return response()->json($request->user());
    }
}
