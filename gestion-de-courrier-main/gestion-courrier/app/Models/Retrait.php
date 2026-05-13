<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Retrait extends Model
{
    protected $fillable = [
        'courrier_id', 'numero_depart', 'date_retrait', 'livre_par',
        'livree_interesse', 'par_poste',
        'mandataire_nom', 'mandataire_cin', 'mandataire_procuration', 'mandataire_delivree',
        'observations',
    ];

    protected $casts = [
        'date_retrait'     => 'date',
        'livree_interesse' => 'boolean',
        'par_poste'        => 'boolean',
    ];

    public function courrier()
    {
        return $this->belongsTo(Courrier::class);
    }
}