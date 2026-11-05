
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('rendez_vous_id')
                ->nullable()
                ->constrained('rendez_vous')
                ->nullOnDelete();

            $table->string('reference')->unique();

            $table->string('type_acte');
            $table->string('nature');
            $table->string('mode');

            $table->decimal('montant', 12, 2);

            $table->string('statut')->default('en_attente');

            $table->string('reference_transaction')->nullable();

            $table->foreignId('enregistre_par')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('motif')->nullable();

            $table->timestamp('paye_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
