<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivrances_partenaires', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ordonnance_id')
                ->constrained('ordonnances')
                ->cascadeOnDelete();

            $table->foreignId('medicament_id')
                ->constrained('medicaments')
                ->restrictOnDelete();

            $table->foreignId('pharmacie_partenaire_id')
                ->constrained('pharmacies_partenaires')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->unsignedInteger('quantite');
            $table->unsignedInteger('quantite_avant');
            $table->unsignedInteger('quantite_apres');

            $table->timestamps();

            $table->index(['ordonnance_id', 'medicament_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivrances_partenaires');
    }
};
