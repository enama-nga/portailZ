<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('partenaire')
                ->nullable()
                ->after('password')
                ->constrained('partenaires')
                ->nullOnDelete();

            $table->boolean('active')
                ->default(true)
                ->after('partenaire');

            $table->foreignId('role')
                ->nullable()
                ->after('active')
                ->constrained('roles')
                ->nullOnDelete();

            $table->unsignedTinyInteger('lang')
                ->default(1) // 1 = French, 2 = English
                ->after('role');

            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['partenaire']);
            $table->dropForeign(['role']);
            $table->dropSoftDeletes();
            $table->dropColumn(['partenaire', 'active', 'role', 'lang']);
        });
    }
};
