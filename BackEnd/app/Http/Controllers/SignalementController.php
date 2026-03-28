<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Signalement;
use App\Models\Commentaire;
use Illuminate\Support\Facades\Auth;

class SignalementController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'commentaire_id' => 'required|integer|exists:commentaires,id',
            'motif' => 'nullable|string|max:255',
        ]);
        $abonne = $request->get('_abonne');
        if (!$abonne) {
            return response()->json(['message' => 'Abonné non authentifié'], 401);
        }
        // Empêcher le double signalement par le même abonné
        $exists = Signalement::where('abonne_id', $abonne->id)
            ->where('commentaire_id', $request->commentaire_id)
            ->exists();
        if ($exists) {
            return response()->json(['message' => 'Vous avez déjà signalé ce commentaire.'], 409);
        }
        $signalement = Signalement::create([
            'abonne_id' => $abonne->id,
            'commentaire_id' => $request->commentaire_id,
            'motif' => $request->motif,
        ]);
        return response()->json($signalement, 201);
    }
}
