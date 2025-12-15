<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tentative extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_debut',
        'date_fin',
        'score_final',
        'est_termine',
        'user_id',
        'quiz_id',
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'est_termine' => 'boolean',
        'score_final' => 'float',
    ];

    // Étudiant qui réalise la tentative
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Quiz concerné
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    // Réponses données par l'étudiant
    public function reponsesEtudiants()
    {
        return $this->hasMany(ReponseEtudiant::class);
    }
}
