<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data', function (Blueprint $table) {
            $table->longText('contenu_indexe')->nullable()->after('description');
            $table->fullText(['titre', 'description', 'contenu_indexe'], 'data_fulltext_search');
        });
    }

    public function down(): void
    {
        Schema::table('data', function (Blueprint $table) {
            $table->dropFullText('data_fulltext_search');
            $table->dropColumn('contenu_indexe');
        });
    }
};
