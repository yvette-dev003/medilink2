<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JournalAcces extends Model
{
    protected $table = 'journal_acces';

    protected $fillable = [
        'dossier_patient_id',
        'acteur_id',
        'action',
        'motif',
        'adresse_ip',
    ];

    public function dossier(): BelongsTo
    {
        return $this->belongsTo(DossierPatient::class, 'dossier_patient_id');
    }

    public function acteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acteur_id');
    }
}