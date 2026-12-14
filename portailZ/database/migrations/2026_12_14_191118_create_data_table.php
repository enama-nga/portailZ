<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data', function (Blueprint $table) {
            $table->id();
            $table->string('reference');
            $table->string('titre');
            $table->text('description')->nullable();
            $table->string('fichier_nom');
            $table->integer('fichier_taille');
            $table->string('extension');
            $table->integer('nombre_lignes');
            $table->string('periode');
            $table->string('statut');
            $table->text('motif_rejet');
            $table->integer('partenaire_id');
            $table->integer('user_id');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data');
    }
};
