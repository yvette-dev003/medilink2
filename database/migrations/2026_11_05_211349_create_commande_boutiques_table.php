<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commande_boutiques', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('reference')->unique();

            $table->string('statut')->default('en_attente');

            $table->string('mode_retrait'); 
            // retrait ou livraison

            $table->string('adresse_livraison')->nullable();
            $table->string('telephone_contact');

            $table->string('mode_paiement');
            // mtn_money, moov_money ou carte

            $table->string('statut_paiement')->default('en_attente');
            $table->string('reference_transaction')->nullable();

            $table->decimal('montant_total', 12, 2)->default(0);

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commande_boutiques');
    }
};