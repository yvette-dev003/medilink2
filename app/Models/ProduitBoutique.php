<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProduitBoutique extends Model
{
    protected $table = 'produits_boutique';

    protected $fillable = [
        'nom',
        'slug',
        'categorie',
        'description',
        'image',
        'prix',
        'stock',
        'sans_ordonnance',
        'actif',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'stock' => 'integer',
        'sans_ordonnance' => 'boolean',
        'actif' => 'boolean',
    ];
}