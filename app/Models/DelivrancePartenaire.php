<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DelivrancePartenaire extends Model
{
    protected $table = 'delivrances_partenaires';

    protected $fillable = [
        'ordonnance_id',
        'medicament_id',
        'pharmacie_partenaire_id',
        'user_id',
        'quantite',
        'quantite_avant',
        'quantite_apres',
    ];

    public function ordonnance(): BelongsTo
    {
        return $this->belongsTo(Ordonnance::class);
    }

    public function medicament(): BelongsTo
    {
        return $this->belongsTo(Medicament::class);
    }

    public function pharmaciePartenaire(): BelongsTo
    {
        return $this->belongsTo(PharmaciePartenaire::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
