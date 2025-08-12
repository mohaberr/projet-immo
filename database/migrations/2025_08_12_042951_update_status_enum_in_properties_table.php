<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // Pour SQLite, nous devons recréer la colonne avec les nouvelles valeurs
            // Ajouter d'abord la nouvelle colonne
            $table->enum('status_new', ['draft', 'disponible', 'sous_offre', 'vendu', 'loue'])->default('disponible');
        });
        
        // Copier les données
        DB::statement('UPDATE properties SET status_new = status');
        
        Schema::table('properties', function (Blueprint $table) {
            // Supprimer l'ancienne colonne et renommer
            $table->dropColumn('status');
        });
        
        Schema::table('properties', function (Blueprint $table) {
            $table->renameColumn('status_new', 'status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->enum('status_new', ['disponible', 'sous_offre', 'vendu', 'loue'])->default('disponible');
        });
        
        // Copier les données en convertissant 'draft' en 'disponible'
        DB::statement("UPDATE properties SET status_new = CASE WHEN status = 'draft' THEN 'disponible' ELSE status END");
        
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        
        Schema::table('properties', function (Blueprint $table) {
            $table->renameColumn('status_new', 'status');
        });
    }
};
