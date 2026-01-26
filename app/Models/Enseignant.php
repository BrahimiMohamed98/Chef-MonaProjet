<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enseignant extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'specialite',
        'photo',
    ];

    public function cours()
    {
        return $this->belongsToMany(Cours::class, 'enseignements');
    }
} 