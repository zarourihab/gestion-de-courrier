<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Reaffectation extends Model
{
    protected $fillable = [
        'courrier_id', 'ancienne_affectation', 'nouvelle_affectation',
        'reaffecte_par', 'date_reaffectation',
    ];

    protected $casts = ['date_reaffectation' => 'date'];

    public function courrier()
    {
        return $this->belongsTo(Courrier::class);
    }
}