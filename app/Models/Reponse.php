<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'contenu',
        'est_correcte',
        'question_id',
    ];

    protected $casts = [
        'est_correcte' => 'boolean',
    ];

    // Question associée
    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    // Réponses étudiants qui ont choisi cette réponse
    public function reponsesEtudiants()
    {
        return $this->hasMany(ReponseEtudiant::class);
    }
}
