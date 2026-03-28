<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbonneController;
use App\Http\Controllers\FavorisController;
use App\Http\Controllers\CommentaireController;
use App\Http\Controllers\SignalementController;

Route::post('/signup', [AbonneController::class, 'signup']);
Route::post('/login', [AbonneController::class, 'login']);
Route::post('/google-auth', [AbonneController::class, 'googleAuth']);

Route::post('/user/profile', [AbonneController::class, 'updateProfile']);

Route::get('/user/profile', function (\Illuminate\Http\Request $request) {
    $token = $request->bearerToken();
    if (!$token) {
        return response()->json(['message' => 'Token manquant'], 401);
    }
    try {
        $decoded = \Firebase\JWT\JWT::decode($token, new \Firebase\JWT\Key(env('JWT_SECRET'), 'HS256'));
        $abonne = \App\Models\Abonne::find($decoded->sub);
        if (!$abonne) {
            return response()->json(['message' => 'Abonné non trouvé'], 404);
        }
        return response()->json([
            'email' => $abonne->email,
            'pseudo' => $abonne->pseudo,
            'avatar' => $abonne->avatar ? url($abonne->avatar) : null,
        ]);
    } catch (\Exception $e) {
        return response()->json(['message' => 'Token invalide : ' . $e->getMessage()], 401);
    }
});

// Remplace l'auth middleware Laravel par un middleware maison pour JWT Abonne
Route::post('/commentaires', function (\Illuminate\Http\Request $request) {
    $token = $request->bearerToken();
    if (!$token) {
        return response()->json(['message' => 'Token manquant'], 401);
    }
    try {
        $decoded = \Firebase\JWT\JWT::decode($token, new \Firebase\JWT\Key(env('JWT_SECRET'), 'HS256'));
        $abonne = \App\Models\Abonne::find($decoded->sub);
        if (!$abonne) {
            return response()->json(['message' => 'Abonné non trouvé'], 404);
        }
        // On délègue à CommentaireController@store en injectant l'abonné
        $controller = app(\App\Http\Controllers\CommentaireController::class);
        $request->merge(['_abonne' => $abonne]);
        return $controller->store($request);
    } catch (\Exception $e) {
        return response()->json(['message' => 'Token invalide : ' . $e->getMessage()], 401);
    }
});
Route::get('/commentaires', [CommentaireController::class, 'index']);

// Route POST pour signaler un commentaire (auth via JWT Abonne)
Route::post('/signalements', function (\Illuminate\Http\Request $request) {
    $token = $request->bearerToken();
    if (!$token) {
        return response()->json(['message' => 'Token manquant'], 401);
    }
    try {
        $decoded = \Firebase\JWT\JWT::decode($token, new \Firebase\JWT\Key(env('JWT_SECRET'), 'HS256'));
        $abonne = \App\Models\Abonne::find($decoded->sub);
        if (!$abonne) {
            return response()->json(['message' => 'Abonné non trouvé'], 404);
        }
        $controller = app(\App\Http\Controllers\SignalementController::class);
        $request->merge(['_abonne' => $abonne]);
        return $controller->store($request);
    } catch (\Exception $e) {
        return response()->json(['message' => 'Token invalide : ' . $e->getMessage()], 401);
    }
});


