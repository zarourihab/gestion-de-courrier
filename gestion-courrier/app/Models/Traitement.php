<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Traitement extends Model
{
    protected $fillable = [
        'courrier_id', 'decision', 'date_traitement', 'traite_par',
        'documents_livres', 'notes', 'envoyer_a',
        'motifs_rejet', 'date_rejet', 'remarques_rejet',
    ];

    protected $casts = [
        'documents_livres' => 'array',
        'motifs_rejet'     => 'array',
        'date_traitement'  => 'date',
        'date_rejet'       => 'date',
    ];

    public function courrier()
    {
        return $this->belongsTo(Courrier::class);
    }
}