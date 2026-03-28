<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Abonne;
use Illuminate\Support\Facades\Hash;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Google_Client;
use Illuminate\Support\Str;

class AbonneController extends Controller
{
    public function signup(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:abonnes',
            'motDePasse' => 'required|min:6',
        ]);

       $abonne = Abonne::create([
    'email' => $validated['email'],
    'motDePasse' => Hash::make($validated['motDePasse']), 
]);

        return response()->json([
            'message' => 'Inscription réussie',
            'abonne' => $abonne
        ], 201);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'motDePasse' => 'required',
        ]);

        $abonne = Abonne::where('email', $validated['email'])->first();

       if (!$abonne || !Hash::check($validated['motDePasse'], $abonne->motDePasse)) {
    return response()->json([
        'message' => 'Email ou mot de passe incorrect'
    ], 401);
}

        // Générer un token JWT
        $token = JWT::encode([
            'sub' => $abonne->id,
            'email' => $abonne->email,
            'iat' => time(),
            'exp' => time() + (60 * 60 * 24) // 24 heures
        ], env('JWT_SECRET'), 'HS256');

        return response()->json([
            'message' => 'Connexion réussie',
            'token' => $token,
            'abonne' => $abonne
        ]);
    }

    public function googleAuth(Request $request)
    {
        try {
            $client = new Google_Client(['client_id' => env('GOOGLE_CLIENT_ID')]);
            $payload = $client->verifyIdToken($request->credential);

            if (!$payload) {
                return response()->json(['message' => 'Token Google invalide'], 401);
            }

            $email = $payload['email'];
            $name = $payload['name'] ?? null;
            $picture = $payload['picture'] ?? null;

            // Vérifier si l'utilisateur existe déjà
            $abonne = Abonne::where('email', $email)->first();

            if (!$abonne) {
                // Créer un nouvel utilisateur
               $abonne = Abonne::create([
    'email' => $email,
    'motDePasse' => Hash::make(Str::random(16)), // Utiliser Hash::make()
    'pseudo' => $name,
    'avatar' => $picture
]);
            }

            // Générer un token JWT
            $token = JWT::encode([
                'sub' => $abonne->id,
                'email' => $abonne->email,
                'iat' => time(),
                'exp' => time() + (60 * 60 * 24) // 24 heures
            ], env('JWT_SECRET'), 'HS256');

            return response()->json([
                'message' => 'Connexion Google réussie',
                'token' => $token,
                'abonne' => $abonne
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Erreur lors de l\'authentification Google: ' . $e->getMessage()], 500);
        }
    }
    public function updateProfile(Request $request)
{
    $token = $request->bearerToken(); // Récupère le token JWT du header Authorization

    if (!$token) {
        return response()->json(['message' => 'Token manquant'], 401);
    }

    try {
        $decoded = JWT::decode($token, new Key(env('JWT_SECRET'), 'HS256'));
        $abonne = Abonne::find($decoded->sub); // 'sub' = ID utilisateur dans ton token

        if (!$abonne) {
            return response()->json(['message' => 'Abonné non trouvé'], 404);
        }

        $validated = $request->validate([
            'email' => 'required|email|unique:abonnes,email,' . $abonne->id,
            'pseudo' => 'nullable|string|max:255',
            'motDePasse' => 'nullable|min:6',
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $abonne->avatar = '/storage/' . $path;
        }

        $abonne->email = $validated['email'];
        $abonne->pseudo = $validated['pseudo'];

        if (!empty($validated['motDePasse'])) {
            $abonne->motDePasse = Hash::make($validated['motDePasse']);
        }

        $abonne->save();

        // Retourner l'URL complète de l'avatar
        return response()->json([
            'message' => 'Profil mis à jour avec succès',
            'abonne' => [
                'email' => $abonne->email,
                'pseudo' => $abonne->pseudo,
                'avatar' => $abonne->avatar ? url($abonne->avatar) : null,
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json(['message' => 'Token invalide : ' . $e->getMessage()], 401);
    }
}
}
