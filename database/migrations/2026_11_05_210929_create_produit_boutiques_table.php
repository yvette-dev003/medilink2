<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produits_boutique', function (Blueprint $table) {
            $table->id();

            $table->string('nom');
            $table->string('slug')->unique();

            $table->string('categorie', 50)->index();

            $table->text('description')->nullable();
            $table->string('image')->nullable();

            $table->decimal('prix', 12, 2);
            $table->unsignedInteger('stock')->default(0);

            $table->boolean('sans_ordonnance')->default(true);
            $table->boolean('actif')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits_boutique');
    }
};