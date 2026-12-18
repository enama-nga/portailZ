<?php

namespace App\Models;

use App\Enums\DataStatus;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Data extends Model
{
    use HasFactory, SoftDeletes , Auditable;

    protected $dates = ['deleted_at'];

        protected $attributes = [
        'statut' => DataStatus::EN_ATTENTE->value,
    ];

    protected $fillable = [
        'reference',
        'titre',
        'description',
        'fichier_path',
        'fichier_nom',
        'fichier_taille',
        'extension',
        'nombre_lignes',
        'periode',
        'statut',
        'motif_rejet',
        'partenaire_id',
        'user_id',
        'validated_by',
        'validated_at',
    ];

    protected function casts(): array
    {
        return [
            'statut' => DataStatus::class,
            'validated_at' => 'datetime',
            'fichier_taille' => 'integer',
            'nombre_lignes' => 'integer',
        ];
    }

    public function partenaireName(): BelongsTo
    {
        return $this->belongsTo(Partenaire::class, 'partenaire_id', 'id');
    }

    public function userName(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function validatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by', 'id');
    }


}
