<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Groupe extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'annee_scolaire',
    ];

    // Étudiants du groupe
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Quiz destinés à ce groupe
    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
}
