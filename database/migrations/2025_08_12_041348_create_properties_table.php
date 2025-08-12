<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->enum('type', ['appartement', 'maison', 'terrain', 'commercial']);
            $table->enum('transaction_type', ['vente', 'location']);
            $table->decimal('price', 10, 2);
            $table->string('address');
            $table->string('city');
            $table->string('postal_code');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->integer('bedrooms')->nullable();
            $table->integer('bathrooms')->nullable();
            $table->decimal('surface_area', 8, 2); // en m²
            $table->decimal('land_area', 8, 2)->nullable(); // en m² pour terrain
            $table->enum('status', ['disponible', 'sous_offre', 'vendu', 'loue'])->default('disponible');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Le courtier qui a créé l'annonce
            $table->boolean('is_featured')->default(false);
            $table->integer('views')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
