<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DossierPatient extends Model
{
    protected $fillable = [
        'numero_dossier',
        'user_id',
        'created_by',
        'nom_complet',
        'telephone',
        'email',
        'date_naissance',
        'sexe',
        'adresse',
        'antecedents_medicaux',
        'allergies',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function agentCreateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}