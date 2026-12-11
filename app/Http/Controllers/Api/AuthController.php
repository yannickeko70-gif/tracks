<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Authentification par jetons Sanctum.
 */
class AuthController extends Controller
{
    /**
     * POST /api/auth/login
     * Vérifie l'email et le mot de passe, puis crée un jeton.
     */
    public function login(Request $request)
    {
        $identifiants = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $identifiants['email'])->first();

        // Même message dans les deux cas : on ne révèle pas si l'email existe
        if (! $user || ! Hash::check($identifiants['password'], $user->password)) {
            return response()->json(['message' => 'Email ou mot de passe incorrect.'], 401);
        }

        // Crée une ligne dans personal_access_tokens et renvoie le jeton EN CLAIR (une seule fois)
        $token = $user->createToken('tracks-react')->plainTextToken;

        return response()->json([
            'token' => $token,
            'type'  => 'Bearer',
            'user'  => $user,
        ]);
    }

    /**
     * GET /api/auth/me  (protégée)
     * Renvoie l'utilisateur à qui appartient le jeton.
     */
    public function me(Request $request)
    {
        return response()->json(['user' => $request->user()]);
    }

    /**
     * POST /api/auth/logout  (protégée)
     * Supprime le jeton utilisé pour cette requête : il ne fonctionnera plus.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Déconnexion réussie.']);
    }
}
