<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Consultation extends Model
{
    protected $table = 'consultations';

    protected $fillable = [
        'dossier_patient_id',
        'rendez_vous_id',
        'soignant_id',
        'parent_id',
        'symptomes',
        'diagnostic',
        'partie_visible_patient',
        'notes_internes',
        'est_cloture',
        'signe_at',
        'signature_nom',
        'signature_role',
    ];

    protected function casts(): array
    {
        return [
            'est_cloture' => 'boolean',
            'signe_at' => 'datetime',
        ];
    }

    public function dossier(): BelongsTo
    {
        return $this->belongsTo(DossierPatient::class, 'dossier_patient_id');
    }

    public function rendezVous(): BelongsTo
    {
        return $this->belongsTo(RendezVous::class, 'rendez_vous_id');
    }

    public function soignant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'soignant_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function ordonnance(): HasOne
    {
        return $this->hasOne(Ordonnance::class);
    }
}