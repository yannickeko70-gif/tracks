<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

/**
 * Authentification par JWT (guard "api", paquet php-open-source-saver/jwt-auth).
 */
class JwtAuthController extends Controller
{
    /**
     * POST /api/jwt/login
     * attempt() vérifie email + mot de passe et fabrique le JWT.
     */
    public function login(Request $request)
    {
        $identifiants = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $token = auth('api')->attempt($identifiants);

        if (! $token) {
            return response()->json(['message' => 'Email ou mot de passe incorrect.'], 401);
        }

        return $this->reponseAvecToken($token);
    }

    /**
     * GET /api/jwt/me  (protégée)
     */
    public function me()
    {
        return response()->json(['user' => auth('api')->user()]);
    }

    /**
     * POST /api/jwt/logout  (protégée)
     * Ajoute le jeton à la liste noire : il est refusé jusqu'à son expiration.
     */
    public function logout()
    {
        auth('api')->logout();

        return response()->json(['message' => 'Déconnexion réussie.']);
    }

    /**
     * POST /api/jwt/refresh
     * Échange un jeton (même expiré depuis peu) contre un nouveau jeton.
     */
    public function refresh()
    {
        try {
            return $this->reponseAvecToken(auth('api')->refresh());
        } catch (JWTException $e) {
            // jeton absent, invalide, sur liste noire ou expiré depuis trop longtemps
            return response()->json(['message' => 'Jeton invalide ou trop ancien : reconnectez-vous.'], 401);
        }
    }

    private function reponseAvecToken(string $token)
    {
        return response()->json([
            'token'       => $token,
            'type'        => 'Bearer',
            'expire_dans' => auth('api')->factory()->getTTL() * 60, // en secondes
        ]);
    }
}

