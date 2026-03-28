<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favoris;
use Illuminate\Support\Facades\Auth;

class FavorisController extends Controller
{
    // Récupérer les favoris de l'utilisateur connecté
    public function index()
    {
        try {
            $abonneId = Auth::id();
            $favoris = Favoris::where('abonne_id', $abonneId)->get();
            return response()->json($favoris);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la récupération des favoris',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // Ajouter un anime aux favoris
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'anime_id' => 'required|integer',
                'titre' => 'required|string',
                'image' => 'required|string',
            ]);

            $favoris = Favoris::create([
                'abonne_id' => Auth::id(),
                'anime_id' => $validated['anime_id'],
                'titre' => $validated['titre'],
                'image' => $validated['image'],
            ]);

            return response()->json($favoris, 201);
        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'ajout du favori : ' . $e->getMessage()); // Journaliser l'erreur
            return response()->json([
                'message' => 'Erreur lors de l\'ajout du favori',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // Supprimer un anime des favoris
    public function destroy($animeId)
    {
        $userId = Auth::id();
        $favoris = Favoris::where('user_id', $userId)->where('anime_id', $animeId)->first();

        if (!$favoris) {
            return response()->json(['message' => 'Favoris non trouvé'], 404);
        }

        $favoris->delete();

        return response()->json(['message' => 'Favoris supprimé avec succès']);
    }
}