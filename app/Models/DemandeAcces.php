<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DemandeAcces extends Model
{
    protected $table = 'demandes_acces';

    protected $fillable = [
        'dossier_patient_id',
        'soignant_id',
        'motif',
        'statut',
        'repondu_at',
    ];

    protected function casts(): array
    {
        return [
            'repondu_at' => 'datetime',
        ];
    }

    public function dossier(): BelongsTo
    {
        return $this->belongsTo(DossierPatient::class, 'dossier_patient_id');
    }

    public function soignant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'soignant_id');
    }
}