<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RendezVous extends Model
{
    protected $table = 'rendez_vous';

    protected $fillable = [
        'user_id',
        'service_suggere',
        'service_confirme',
        'date_rendez_vous',
        'motif',
        'symptomes',
        'type_entree',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_rendez_vous' => 'datetime',
            'symptomes' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}