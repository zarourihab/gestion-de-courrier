<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parametre extends Model
{
    protected $fillable = ['type', 'valeur', 'ordre'];

    // Helper: get all values for a given type, ordered
    public static function valeurs(string $type): array
    {
        return self::where('type', $type)->orderBy('ordre')->orderBy('id')->pluck('valeur')->toArray();
    }
}
