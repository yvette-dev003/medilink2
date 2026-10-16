<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rendez_vous', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('service_suggere');
            $table->string('service_confirme')->nullable();

            $table->dateTime('date_rendez_vous');

            $table->text('motif');
            $table->json('symptomes')->nullable();

            $table->string('type_entree')
                ->default('avec_rdv');

            $table->string('statut')
                ->default('a_valider');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rendez_vous');
    }
};