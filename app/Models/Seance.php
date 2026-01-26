<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seance extends Model
{
    use HasFactory;

    protected $fillable = [
        'cours_id',
        'date',
        'heure',
        'duree',
    ];

    public function cours()
    {
        return $this->belongsTo(Cours::class);
    }
} 