
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rendez_vous', function (Blueprint $table) {
            if (!Schema::hasColumn('rendez_vous', 'statut_paiement')) {
                $table->string('statut_paiement')
                    ->default('non_paye');
            }

            if (!Schema::hasColumn('rendez_vous', 'montant_paye')) {
                $table->decimal('montant_paye', 12, 2)
                    ->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('rendez_vous', function (Blueprint $table) {
            if (Schema::hasColumn('rendez_vous', 'statut_paiement')) {
                $table->dropColumn('statut_paiement');
            }

            if (Schema::hasColumn('rendez_vous', 'montant_paye')) {
                $table->dropColumn('montant_paye');
            }
        });
    }
};
