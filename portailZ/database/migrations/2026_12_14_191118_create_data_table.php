<?php

use App\Enums\DataStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
        public function up(): void
    {
        Schema::create('data', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->string('titre');
            $table->text('description')->nullable();

            // File metadata
            $table->string('fichier_path');
            $table->string('fichier_nom');
            $table->unsignedBigInteger('fichier_taille')->default(0);
            $table->string('extension', 10)->default('csv');
            $table->unsignedInteger('nombre_lignes')->nullable();
            $table->string('periode', 50)->nullable();

            // Workflow status
            $table->string('statut', 30)->default(DataStatus::EN_ATTENTE->value);
            $table->text('motif_rejet')->nullable();

            // Foreign keys
            $table->foreignId('partenaire_id')->constrained('partenaires')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data');
    }
};
