<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Livre extends Model
{
    //
    protected $fillable = [
        'titre',
        'auteur',
        'auteur_description',
        'categorie',
        'resume',
        'disponible',
        'image',
    ];

}
