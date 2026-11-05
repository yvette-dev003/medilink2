<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommandeBoutique extends Model
{
    protected $table = 'commande_boutiques';

    protected $fillable = [
        'user_id',
        'reference',
        'statut',
        'mode_retrait',
        'adresse_livraison',
        'telephone_contact',
        'mode_paiement',
        'statut_paiement',
        'reference_transaction',
        'montant_total',
        'notes',
    ];

    protected $casts = [
        'montant_total' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(
            LigneCommandeBoutique::class,
            'commande_boutique_id'
        );
    }
}