<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes_acces', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dossier_patient_id')
                ->constrained('dossier_patients')
                ->cascadeOnDelete();

            $table->foreignId('soignant_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('motif');
            $table->string('statut')->default('en_attente');
            $table->timestamp('repondu_at')->nullable();

            $table->timestamps();

            $table->index([
                'dossier_patient_id',
                'soignant_id',
                'statut',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes_acces');
    }
};