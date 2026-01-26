<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Hash;

class Admin extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'name',
        'email',
        'mot_de_passe',
        'password',
    ];

    protected $hidden = [
        'mot_de_passe',
    ];

    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }

    public function getNameAttribute()
    {
        return $this->nom;
    }

    public function setNameAttribute($value)
    {
        $this->attributes['nom'] = $value;
    }

    public function getPasswordAttribute()
    {
        return $this->mot_de_passe;
    }

    public function setPasswordAttribute($value)
    {
        $this->attributes['mot_de_passe'] = Hash::needsRehash($value)
            ? bcrypt($value)
            : $value;
    }
} 