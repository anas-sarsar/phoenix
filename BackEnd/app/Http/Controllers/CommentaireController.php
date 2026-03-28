<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commentaire;
use App\Models\Abonne;
use Illuminate\Support\Facades\Auth;

class CommentaireController extends Controller
{
    public function index()
    {
        $comments = Commentaire::with('abonne:id,pseudo,avatar')
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json($comments);
    }

    public function store(Request $request)
    {
        $request->validate([
            'contenu' => 'required|string',
        ]);
        // Récupère l'abonné injecté par la route personnalisée
        $abonne = $request->get('_abonne');
        if (!$abonne) {
            return response()->json(['message' => 'Abonné non authentifié'], 401);
        }
        $comment = Commentaire::create([
            'contenu' => $request->contenu,
            'date' => now(),
            'abonne_id' => $abonne->id,
        ]);
        return response()->json($comment->load('abonne:id,pseudo,avatar'), 201);
    }
}
