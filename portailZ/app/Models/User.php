<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes , Auditable;

    public const LANG_FR = 1;
    public const LANG_EN = 2;

    protected $fillable = [
        'name',
        'email',
        'password',
        'partenaire',
        'active',
        'role',
        'lang',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'active' => 'boolean',
            'lang' => 'integer',
        ];
    }

    public function roleName(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role', 'id');
    }

    public function partenaireName(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class, 'partenaire', 'id');
    }

    /**
     * Retourne le code langue Laravel ('fr' ou 'en')
     */
    public function getLocaleCodeAttribute(): string
    {
        return $this->lang === self::LANG_EN ? 'en' : 'fr';
    }

    public function hasRole(string|array $roles): bool
    {
        $userRole =  $this->roleName?->nom;

        if (! $userRole) {
            return false;
        }
        return in_array(strtolower($userRole), array_map('strtolower', (array) $roles), true);
    }
}
