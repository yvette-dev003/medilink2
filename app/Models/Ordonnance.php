<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ordonnance extends Model
{
    protected $fillable = [
        'consultation_id',
        'dossier_patient_id',
        'soignant_id',
        'code_unique',
        'type',
        'statut',
        'renouvellements_max',
        'renouvellements_effectues',
        'delai_min_renouvellement_jours',
        'date_arret',
    ];

    protected function casts(): array
    {
        return [
            'date_arret' => 'datetime',
        ];
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function dossier(): BelongsTo
    {
        return $this->belongsTo(DossierPatient::class, 'dossier_patient_id');
    }

    public function soignant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'soignant_id');
    }

    public function medicaments(): BelongsToMany
    {
        return $this->belongsToMany(
            Medicament::class,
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