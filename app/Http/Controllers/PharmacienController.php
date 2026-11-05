<?php

namespace App\Http\Controllers;

use App\Models\Lot;
use App\Models\Medicament;
use App\Models\MouvementStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Ordonnance;
use App\Models\JournalAcces;

class PharmacienController extends Controller
{
    public function index()
    {
        $medicaments = Medicament::where('actif', true)
            ->withSum('lots as stock_total', 'quantite_restante')
            ->orderBy('nom')
            ->get();

        $stocksBas = $medicaments->filter(
            fn ($medicament) =>
                (int) ($medicament->stock_total ?? 0)
                < (int) $medicament->seuil_alerte
        )->count();

        $peremptionProche = Lot::where(
            'quantite_restante',
            '>',
            0
        )
            ->whereDate(
                'date_peremption',
                '<=',
                today()->addDays(30)
            )
            ->count();

        $lots = Lot::with('medicament')
            ->where('quantite_restante', '>', 0)
            ->orderBy('date_peremption')
            ->get();

        $mouvements = MouvementStock::with([
            'lot.medicament',
            'user',
        ])
            ->latest()
            ->limit(10)
            ->get();

        return view('espace.pharmacie.index', compact(
            'medicaments',
            'stocksBas',
            'peremptionProche',
            'lots',
            'mouvements'
        ));
    }

    public function storeLot(Request $request)
    {
        $data = $request->validate([
            'medicament_id' => [
                'required',
                'integer',
                'exists:medicaments,id',
            ],
            'numero_lot' => [
                'required',
                'string',
                'max:100',
            ],
            'date_peremption' => [
                'required',
                'date',
                'after:today',
            ],
            'quantite' => [
                'required',
                'integer',
                'min:1',
                'max:100000',
            ],
            'prix_achat' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999',
            ],
            'motif' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $medicament = Medicament::where('actif', true)
            ->findOrFail($data['medicament_id']);

        DB::transaction(function () use ($request, $data, $medicament) {
            $lot = Lot::where('medicament_id', $medicament->id)
                ->where('numero_lot', trim($data['numero_lot']))
                ->lockForUpdate()
                ->first();

            if (
                $lot &&
                $lot->date_peremption->toDateString()
                    !== $data['date_peremption']
            ) {
                throw ValidationException::withMessages([
                    'numero_lot' =>
                        'Ce numéro de lot existe déjà pour ce médicament avec une autre date de péremption.',
                ]);
            }

            $avant = $lot ? $lot->quantite_restante : 0;
            $quantite = (int) $data['quantite'];
            $apres = $avant + $quantite;

            if ($lot) {
                $lot->update([
                    'quantite_initiale' =>
                        $lot->quantite_initiale + $quantite,
                    'quantite_restante' => $apres,
                    'prix_achat' => $data['prix_achat']
                        ?? $lot->prix_achat,
                ]);
            } else {
                $lot = Lot::create([
                    'medicament_id' => $medicament->id,
                    'numero_lot' => trim($data['numero_lot']),
                    'date_peremption' => $data['date_peremption'],
                    'quantite_initiale' => $quantite,
                    'quantite_restante' => $quantite,
                    'prix_achat' => $data['prix_achat'] ?? 0,
                    'created_by' => auth()->id(),
                ]);
            }

            MouvementStock::create([
                'lot_id' => $lot->id,
                'user_id' => auth()->id(),
                'type' => 'entree',
                'quantite' => $quantite,
                'quantite_avant' => $avant,
                'quantite_apres' => $apres,
                'motif' => $data['motif']
                    ?? 'Réception de stock : ' . $medicament->nom,
            ]);
        });

        return redirect()
            ->route('espace.pharmacie')
            ->with('success', 'Entrée de stock enregistrée avec succès.');
    }

    public function verifierOrdonnance(Request $request)
    {
        $code = trim((string) $request->query('code', ''));
        $ordonnance = null;

        if ($code !== '') {
            $ordonnance = Ordonnance::with('medicaments')
                ->where('code_unique', $code)
                ->first();

            if ($ordonnance) {
                foreach ($ordonnance->medicaments as $medicament) {
                    $medicament->stock_disponible = (int) Lot::where(
                        'medicament_id',
                        $medicament->id
                    )
                        ->where('quantite_restante', '>', 0)
                        ->whereDate('date_peremption', '>=', today())
                        ->sum('quantite_restante');
                }
            }
        }

        return view('espace.pharmacie.ordonnance', compact(
            'ordonnance',
            'code'
        ));
    }


    public function delivrerOrdonnance(
        Request $request,
        Ordonnance $ordonnance
    ) {
        $validated = $request->validate([
            'quantites' => ['nullable', 'array'],
            'quantites.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $quantitesSaisies = $validated['quantites'] ?? [];

        DB::transaction(function () use (
            $ordonnance,
            $quantitesSaisies,
            $request
        ) {
            $ordonnance = Ordonnance::whereKey($ordonnance->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($ordonnance->statut === 'entierement_delivree') {
                throw ValidationException::withMessages([
                    'quantites' => 'Cette ordonnance a déjà été entièrement délivrée.',
                ]);
            }

            $ordonnance->load('medicaments');

            $selection = [];

            foreach ($ordonnance->medicaments as $medicament) {
                $id = $medicament->id;
                $quantite = (int) ($quantitesSaisies[$id] ?? 0);

                $prescrite = (int) $medicament->pivot->quantite_prescrite;
                $dejaDelivree = (int) $medicament->pivot->quantite_delivree;
                $resteAPayer = $prescrite - $dejaDelivree;

                if ($quantite > $resteAPayer) {
                    throw ValidationException::withMessages([
                        'quantites' => "La quantité demandée dépasse le reste à délivrer pour {$medicament->nom}.",
                    ]);
                }

                if ($quantite === 0) {
                    continue;
                }

                // FEFO : sélectionner les lots non périmés,
                // en commençant par la date de péremption la plus proche.
                $lots = Lot::where('medicament_id', $id)
                    ->where('quantite_restante', '>', 0)
                    ->whereDate('date_peremption', '>=', today())
                    ->orderBy('date_peremption')
                    ->lockForUpdate()
                    ->get();

                $stockDisponible = (int) $lots->sum('quantite_restante');

                if ($quantite > $stockDisponible) {
                    throw ValidationException::withMessages([
                        'quantites' => "Stock insuffisant pour {$medicament->nom}. Stock disponible : {$stockDisponible}.",
                    ]);
                }

                $selection[] = [
                    'medicament_id' => $id,
                    'quantite' => $quantite,
                    'deja_delivree' => $dejaDelivree,
                    'lots' => $lots,
                ];
            }

            if (count($selection) === 0) {
                throw ValidationException::withMessages([
                    'quantites' => 'Saisis au moins une quantité à délivrer supérieure à zéro.',
                ]);
            }

            foreach ($selection as $ligne) {
                $quantiteRestante = $ligne['quantite'];

                foreach ($ligne['lots'] as $lot) {
                    if ($quantiteRestante <= 0) {
                        break;
                    }

                    $avant = (int) $lot->quantite_restante;
                    $sortie = min($avant, $quantiteRestante);

                    if ($sortie <= 0) {
                        continue;
                    }

                    $lot->quantite_restante = $avant - $sortie;
                    $lot->save();

                    MouvementStock::create([
                        'lot_id' => $lot->id,
                        'user_id' => auth()->id(),
                        'type' => 'sortie_ordonnance',
                        'quantite' => $sortie,
                        'quantite_avant' => $avant,
                        'quantite_apres' => $avant - $sortie,
                        'motif' => 'Délivrance de l’ordonnance '
                            . $ordonnance->code_unique,
                    ]);

                    $quantiteRestante -= $sortie;
                }

                if ($quantiteRestante > 0) {
                    throw ValidationException::withMessages([
                        'quantites' => 'Le stock a changé. Vérifie les quantités disponibles puis réessaie.',
                    ]);
                }

                $ordonnance->medicaments()->updateExistingPivot(
                    $ligne['medicament_id'],
                    [
                        'quantite_delivree' =>
                            $ligne['deja_delivree'] + $ligne['quantite'],
                    ]
                );
            }

            $ordonnance->load('medicaments');

            $tousDelivres = $ordonnance->medicaments->isNotEmpty()
                && $ordonnance->medicaments->every(
                    fn ($medicament) =>
                        (int) $medicament->pivot->quantite_delivree
                        >= (int) $medicament->pivot->quantite_prescrite
                );

            $ordonnance->statut = $tousDelivres
                ? 'entierement_delivree'
                : 'partiellement_delivree';

            $ordonnance->save();

            JournalAcces::create([
                'dossier_patient_id' => $ordonnance->dossier_patient_id,
                'acteur_id' => auth()->id(),
                'action' => 'ordonnance_delivree_pharmacie_hospitaliere',
                'motif' => $tousDelivres
                    ? 'Ordonnance entièrement délivrée'
                    : 'Délivrance partielle de l’ordonnance',
                'adresse_ip' => $request->ip(),
            ]);
        });

        return redirect()
            ->route('pharmacie.ordonnance.verifier', [
                'code' => $ordonnance->code_unique,
            ])
            ->with('success', 'Délivrance enregistrée et stock mis à jour.');
    }
}