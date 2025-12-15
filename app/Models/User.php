<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, TwoFactorAuthenticatable, HasApiTokens;

    protected $fillable = [
        'name',
        'nom',
        'email',
        'password',
        'role',
        'matricule',
        'groupe_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relations

    // Un étudiant appartient éventuellement à un groupe
    public function groupe()
    {
        return $this->belongsTo(Groupe::class);
    }

    // Un étudiant a plusieurs tentatives
    public function tentatives()
    {
        return $this->hasMany(Tentative::class);
    }

    // Un prof gère plusieurs modules (Many-to-Many)
    public function modules()
    {
        return $this->belongsToMany(Module::class);
    }

    // Un prof crée plusieurs quiz
    public function quizzesCrees()
    {
        return $this->hasMany(Quiz::class, 'auteur_id');
    }
}
