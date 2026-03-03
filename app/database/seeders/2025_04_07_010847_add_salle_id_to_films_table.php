<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('films', function (Blueprint $table) {
            $table->unsignedBigInteger('salle_id')->nullable(); // Retirer `->after('categorie')`

            // Clé étrangère (optionnelle mais recommandée)
            $table->foreign('salle_id')->references('id')->on('salles')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('films', function (Blueprint $table) {
            // Supprimer d'abord la contrainte de clé étrangère si elle existe
            $table->dropForeign(['salle_id']);
            $table->dropColumn('salle_id');
        });
    }
};
