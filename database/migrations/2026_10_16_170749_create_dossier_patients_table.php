<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dossier_patients', function (Blueprint $table) {
            $table->id();

            $table->string('numero_dossier')->unique();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('nom_complet');
            $table->string('telephone', 30);
            $table->string('email')->nullable();

            $table->date('date_naissance')->nullable();
            $table->string('sexe', 30)->nullable();
            $table->string('adresse')->nullable();

            $table->text('antecedents_medicaux')->nullable();
            $table->text('allergies')->nullable();

            $table->timestamps();

            $table->index(['nom_complet', 'telephone']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dossier_patients');
    }
};