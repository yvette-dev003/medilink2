<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dossier_patient_id')
                ->constrained('dossier_patients')
                ->restrictOnDelete();

            $table->foreignId('rendez_vous_id')
                ->nullable()
                ->constrained('rendez_vous')
                ->nullOnDelete();

            $table->foreignId('soignant_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Une correction ultérieure sera enregistrée en complément.
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('consultations')
                ->nullOnDelete();

            $table->text('symptomes')->nullable();
            $table->text('diagnostic')->nullable();

            // Partie communicable au patient.
            $table->text('partie_visible_patient')->nullable();

            // Notes de travail réservées à l'équipe soignante.
            $table->text('notes_internes')->nullable();

            $table->boolean('est_cloture')->default(false);
            $table->timestamp('signe_at')->nullable();
            $table->string('signature_nom')->nullable();
            $table->string('signature_role')->nullable();

            $table->timestamps();

            $table->index(['dossier_patient_id', 'est_cloture']);
            $table->index('rendez_vous_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};