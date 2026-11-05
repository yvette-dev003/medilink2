<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lots', function (Blueprint $table) {
            $table->id();

            $table->foreignId('medicament_id')
                ->constrained('medicaments')
                ->restrictOnDelete();

            $table->string('numero_lot', 100);
            $table->date('date_peremption');

            $table->unsignedInteger('quantite_initiale')->default(0);
            $table->unsignedInteger('quantite_restante')->default(0);

            $table->decimal('prix_achat', 12, 2)->default(0);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(
                ['medicament_id', 'numero_lot'],
                'lots_medicament_numero_unique'
            );

            $table->index(['date_peremption', 'quantite_restante']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lots');
    }
};