<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ligne_commande_boutiques', function (Blueprint $table) {
            $table->id();

            $table->foreignId('commande_boutique_id')
                ->constrained('commande_boutiques')
                ->cascadeOnDelete();

            $table->foreignId('produit_boutique_id')
                ->nullable()
                ->constrained('produits_boutique')
                ->nullOnDelete();

            $table->string('nom_produit');
            $table->decimal('prix_unitaire', 12, 2);
            $table->unsignedInteger('quantite');
            $table->decimal('sous_total', 12, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ligne_commande_boutiques');
    }
};