<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courrier extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_ordre',
        'annee',
        'impot',
        'destination',
        'nom_prenom',
        'cin',
        'adresse',
        'ville',
        'type_courrier',
        'date_reception',
        'objet',
        'status'
    ];
}