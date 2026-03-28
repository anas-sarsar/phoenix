<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Signalement extends Model
{
    use HasFactory;

    protected $fillable = [
        'abonne_id',
        'commentaire_id',
        'motif',
    ];

    public function abonne()
    {
        return $this->belongsTo(Abonne::class);
    }

    public function commentaire()
    {
        return $this->belongsTo(Commentaire::class);
    }
}
