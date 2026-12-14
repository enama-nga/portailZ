<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Data extends Model
{
    use HasFactory, SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'reference',
        'titre',
        'description',
        'fichier_nom',
        'fichier_taille',
        'extension',
        'nombre_lignes',
        'periode',
        'statut',
        'motif_rejet',
        'partenaire_id',
        'user_id',
    ];
}
