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
               Schema::create('products', function (Blueprint $table) {
            $table->id();
            // AJOUTEZ CES LIGNES :
            $table->string('name', 100); // Nom du produit (chaîne de 100 caractères max)
            $table->text('description')->nullable(); // Description du produit (texte long, peut être vide)
            $table->decimal('price', 8, 2); // Prix (nombre décimal, ex: 123456.78)
            $table->integer('stock')->default(0); // Quantité en stock (nombre entier, par défaut 0)
            // FIN DE L'AJOUT
            $table->timestamps(); // Ajoute les colonnes created_at et updated_at
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
