<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paiement extends Model
{
    protected $fillable = [
        'user_id',
        'rendez_vous_id',
        'reference',
        'type_acte',
        'nature',
        'mode',
        'montant',
        'statut',
        'reference_transaction',
        'enregistre_par',
        'motif',
        'paye_at',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'paye_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rendezVous(): BelongsTo
    {
        return $this->belongsTo(RendezVous::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistre_par');
    }
}