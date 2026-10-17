<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordonnance_medicament', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ordonnance_id')
                ->constrained('ordonnances')
                ->restrictOnDelete();

            $table->foreignId('medicament_id')
                ->constrained('medicaments')
                ->restrictOnDelete();

            $table->string('posologie');
            $table->unsignedInteger('quantite_prescrite');
            $table->unsignedInteger('quantite_delivree')->default(0);
            $table->unsignedSmallInteger('duree_jours')->nullable();
            $table->text('instructions')->nullable();

            $table->timestamps();

            $table->index(['ordonnance_id', 'medicament_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordonnance_medicament');
    }
};