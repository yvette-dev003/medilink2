<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordonnances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('consultation_id')
                ->unique()
                ->constrained('consultations')
                ->restrictOnDelete();

            $table->foreignId('dossier_patient_id')
                ->constrained('dossier_patients')
                ->restrictOnDelete();

            $table->foreignId('soignant_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('code_unique', 64)->unique();

            $table->string('type')->default('simple');
            $table->string('statut')->default('active');

            $table->unsignedSmallInteger('renouvellements_max')->nullable();
            $table->unsignedSmallInteger('renouvellements_effectues')->default(0);
            $table->unsignedSmallInteger(
                'delai_min_renouvellement_jours'
            )->nullable();

            $table->timestamp('date_arret')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordonnances');
    }
};