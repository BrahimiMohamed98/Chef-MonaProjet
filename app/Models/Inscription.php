<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_inscription',
        'nom_complet',
        'date_naissance',
        'adresse',
        'telephone_parent1',
        'telephone_parent2',
        'niveau',
        'date_inscription',
        'cours_id',
    ];

    public function cours()
    {
        return $this->belongsTo(Cours::class);
    }
} 