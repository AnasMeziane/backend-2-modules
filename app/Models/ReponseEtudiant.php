<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReponseEtudiant extends Model
{
    use HasFactory;

    protected $fillable = [
        'tentative_id',
        'question_id',
        'reponse_id',
        'contenu_texte',
    ];

    // Tentative
    public function tentative()
    {
        return $this->belongsTo(Tentative::class);
    }

    // Question concernée
    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    // Réponse choisie (peut être null pour les questions ouvertes)
    public function reponse()
    {
        return $this->belongsTo(Reponse::class);
    }
}
