<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'type_cours',
        'niveau',
        'nombre_seances',
        'prix_dinar',
        'start_date',
        'image',
        'featured',
    ];

    public function seances()
    {
        return $this->hasMany(Seance::class);
    }

    public function inscriptions()
    {
        return $this->hasMany(Inscription::class);
    }

    public function enseignants()
    {
        return $this->belongsToMany(Enseignant::class, 'enseignements');
    }
} 