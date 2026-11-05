<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PharmaciePartenaire extends Model
{
    protected $table = 'pharmacies_partenaires';

    protected $fillable = [
        'user_id',
        'nom',
        'localisation',
        'numero_licence',
        'statut',
        'validee_at',
        'validee_par',
    ];

    protected function casts(): array
    {
        return [
            'validee_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function valideePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validee_par');
    }

    public function delivrances(): HasMany
    {
        return $this->hasMany(DelivrancePartenaire::class);
    }
}
