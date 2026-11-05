<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LigneCommandeBoutique extends Model
{
    protected $table = 'ligne_commande_boutiques';

    protected $fillable = [
        'commande_boutique_id',
        'produit_boutique_id',
        'nom_produit',
        'prix_unitaire',
        'quantite',
        'sous_total',
    ];

    protected $casts = [
        'prix_unitaire' => 'decimal:2',
        'quantite' => 'integer',
        'sous_total' => 'decimal:2',
    ];

    public function commande(): BelongsTo
    {
        return $this->belongsTo(
            CommandeBoutique::class,
            'commande_boutique_id'
        );
    }

    public function produit(): BelongsTo
    {
        return $this->belongsTo(ProduitBoutique::class);
    }
}