<?php

namespace Database\Seeders;

use App\Models\Medicament;
use Illuminate\Database\Seeder;

class MedicamentSeeder extends Seeder
{
    public function run(): void
    {
        $medicaments = [
            [
                'nom' => 'Paracétamol',
                'forme' => 'Comprimé',
                'dosage' => '500 mg',
                'unite' => 'comprimé',
                'seuil_alerte' => 20,
                'actif' => true,
            ],
            [
                'nom' => 'Amoxicilline',
                'forme' => 'Gélule',
                'dosage' => '500 mg',
                'unite' => 'gélule',
                'seuil_alerte' => 20,
                'actif' => true,
            ],
            [
                'nom' => 'Ibuprofène',
                'forme' => 'Comprimé',
                'dosage' => '200 mg',
                'unite' => 'comprimé',
                'seuil_alerte' => 20,
                'actif' => true,
            ],
            [
                'nom' => 'Vitamine C',
                'forme' => 'Comprimé',
                'dosage' => '500 mg',
                'unite' => 'comprimé',
                'seuil_alerte' => 20,
                'actif' => true,
            ],
        ];

        foreach ($medicaments as $medicament) {
            Medicament::updateOrCreate(
                ['nom' => $medicament['nom']],
                $medicament
            );
        }
    }
}