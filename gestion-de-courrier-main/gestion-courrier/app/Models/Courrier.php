<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courrier extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_ordre', 'annee', 'identifiant', 'impot',
        'destination', 'nom_prenom', 'cin', 'adresse', 'ville',
        'type_courrier', 'type_attestation', 'impots_concernes',
        'annees_concernees', 'objet', 'remarque', 'reponse_au',
        'date_reception', 'status', 'assigned_role', 'assigned_unit',
    ];

    protected $casts = [
        'impots_concernes'  => 'array',
        'annees_concernees' => 'array',
        'date_reception'    => 'date',
    ];

    // ─── Relations ─────────────────────────────────────────────────────────────

    public function receptions()
    {
        return $this->hasMany(Reception::class);
    }

    public function reaffectations()
    {
        return $this->hasMany(Reaffectation::class);
    }

    public function traitements()
    {
        return $this->hasMany(Traitement::class);
    }

    public function retrait()
    {
        return $this->hasOne(Retrait::class);
    }

    // ─── Scopes ────────────────────────────────────────────────────────────────

    public function scopeEnAttente($query)
    {
        return $query->where('status', 'en_attente');
    }

    public function scopeRecuSubdivision($query)
    {
        return $query->where('status', 'recu_subdivision');
    }

    public function scopeReaffecte($query)
    {
        return $query->where('status', 'reaffecte');
    }

    public function scopeRecuGestionnaire($query)
    {
        return $query->where('status', 'recu_gestionnaire');
    }

    public function scopeTraite($query)
    {
        return $query->where('status', 'traite');
    }

    public function scopeRejete($query)
    {
        return $query->where('status', 'rejete');
    }

    public function scopeArchive($query)
    {
        return $query->where('status', 'retrait');
    }

    // ─── Helpers ───────────────────────────────────────────────────────────────

    public static function nextNumeroOrdre(): int
    {
        $max = static::max('numero_ordre');
        return $max ? $max + 1 : 1;
    }

    public function statusLabel(): string
    {
        return match($this->status) {
            'en_attente'       => 'En attente',
            'recu_subdivision' => 'Reçu (Subdivision)',
            'reaffecte'        => 'Réaffecté',
            'recu_gestionnaire'=> 'Reçu (Gestionnaire)',
            'en_cours'         => 'En cours de traitement',
            'traite'           => 'Traité',
            'rejete'           => 'Rejeté',
            'retrait'          => 'Archivé / Retiré',
            default            => $this->status,
        };
    }

    public function statusBadgeClass(): string
    {
        return match($this->status) {
            'en_attente'       => 'badge-warning',
            'recu_subdivision' => 'badge-info',
            'reaffecte'        => 'badge-secondary',
            'recu_gestionnaire'=> 'badge-primary',
            'en_cours'         => 'badge-en-cours',
            'traite'           => 'badge-success',
            'rejete'           => 'badge-danger',
            'retrait'          => 'badge-dark',
            default            => 'badge-light',
        };
    }
}