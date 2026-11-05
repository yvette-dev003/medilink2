<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharmacies_partenaires', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('nom');
            $table->string('localisation');
            $table->string('numero_licence', 100)->unique();

            // Une inscription attend la validation de l'administration.
            $table->string('statut')->default('en_attente');

            $table->timestamp('validee_at')->nullable();

            $table->foreignId('validee_par')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pharmacies_partenaires');
    }
};
