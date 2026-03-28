<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Commentaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'contenu',
        'date',
        'abonne_id',
    ];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function abonne()
    {
        return $this->belongsTo(Abonne::class);
    }
}