<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lot extends Model
{
    protected $table = 'lots';

    protected $fillable = [
        'medicament_id',
        'numero_lot',
        'date_peremption',
        'quantite_initiale',
        'quantite_restante',
        'prix_achat',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date_peremption' => 'date',
            'prix_achat' => 'decimal:2',
        ];
    }

    public function medicament(): BelongsTo
    {
        return $this->belongsTo(Medicament::class);
    }

    public function createur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementStock::class);
    }
}