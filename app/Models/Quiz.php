<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'duree_minutes',
        'date_creation',
        'est_publie',
        'module_id',
        'groupe_id',
        'auteur_id',
    ];

    protected $casts = [
        'date_creation' => 'datetime',
        'est_publie' => 'boolean',
    ];

    // Appartient à un module
    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    // Destiné à un groupe
    public function groupe()
    {
        return $this->belongsTo(Groupe::class);
    }

    // Auteur (prof)
    public function auteur()
    {
        return $this->belongsTo(User::class, 'auteur_id');
    }

    // Questions du quiz
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    // Tentatives associées
    public function tentatives()
    {
        return $this->hasMany(Tentative::class);
    }
}
