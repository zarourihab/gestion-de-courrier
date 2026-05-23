<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // ─── Rôles disponibles ────────────────────────────────────────────────
    const ROLE_CHEF_SERVICE      = 'chef_service';
    const ROLE_CHEF_SUBDIVISION  = 'chef_subdivision';
    const ROLE_CHEF_SECTION      = 'chef_section';
    const ROLE_GESTIONNAIRE      = 'gestionnaire';

    // Hiérarchie : chef_service > chef_subdivision > chef_section > gestionnaire
    const HIERARCHY = [
        self::ROLE_CHEF_SERVICE     => 4,
        self::ROLE_CHEF_SUBDIVISION => 3,
        self::ROLE_CHEF_SECTION     => 2,
        self::ROLE_GESTIONNAIRE     => 1,
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'unite',
        'bureau_ordre',
        'forcer_retrait',
        'deuxieme_us',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ─── Helpers rôles ────────────────────────────────────────────────────

    public function isChefService(): bool
    {
        return $this->role === self::ROLE_CHEF_SERVICE;
    }

    public function isChefSubdivision(): bool
    {
        return $this->role === self::ROLE_CHEF_SUBDIVISION;
    }

    public function isChefSection(): bool
    {
        return $this->role === self::ROLE_CHEF_SECTION;
    }

    public function isGestionnaire(): bool
    {
        return $this->role === self::ROLE_GESTIONNAIRE;
    }

    /** Label lisible du rôle */
    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_CHEF_SERVICE     => 'Chef de Service',
            self::ROLE_CHEF_SUBDIVISION => 'Chef de Subdivision',
            self::ROLE_CHEF_SECTION     => 'Chef de Section',
            self::ROLE_GESTIONNAIRE     => 'Gestionnaire',
            default                     => $this->role,
        };
    }

    // ─── Relations ────────────────────────────────────────────────────────

    /** Courriers affectés à cet utilisateur */
    public function courriersAssignes()
    {
        return $this->hasMany(Courrier::class, 'assigned_to');
    }
}