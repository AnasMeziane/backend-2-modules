<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'code',
    ];

    // Profs responsables (Many-to-Many)
    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    // Quiz du module
    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
}
