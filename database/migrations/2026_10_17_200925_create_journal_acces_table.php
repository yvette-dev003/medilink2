<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journal_acces', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dossier_patient_id')
                ->constrained('dossier_patients')
                ->cascadeOnDelete();

            $table->foreignId('acteur_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('action');
            $table->text('motif')->nullable();
            $table->string('adresse_ip', 45)->nullable();

            $table->timestamps();

            $table->index(['dossier_patient_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_acces');
    }
};