<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'enonce',
        'points',
        'type',
        'quiz_id',
    ];

    // Quiz parent
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    // Réponses possibles
    public function reponses()
    {
        return $this->hasMany(Reponse::class);
    }

    // Réponses des étudiants pour cette question
    public function reponsesEtudiants()
    {
        return $this->hasMany(ReponseEtudiant::class);
    }
}
