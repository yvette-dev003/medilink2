<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Medicament extends Model
{
    protected $fillable = [
        'nom',
        'forme',
        'dosage',
        'unite',
        'seuil_alerte',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
        ];
    }

    public function ordonnances(): BelongsToMany
    {
        return $this->belongsToMany(
            Ordonnance::class,
            'ordonnance_medicament'
        )->withPivot([
            'posologie',
            'quantite_prescrite',
            'quantite_delivree',
            'duree_jours',
            'instructions',
        ])->withTimestamps();
    }
}