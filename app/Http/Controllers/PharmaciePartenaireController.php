<?php

namespace App\Http\Controllers;

use App\Models\DelivrancePartenaire;
use App\Models\Ordonnance;
use App\Models\PharmaciePartenaire;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PharmaciePartenaireController extends Controller
{
    /**
     * Afficher la page du partenaire.
     */
    public function index()
    {
        $profil = PharmaciePartenaire::where(
            'user_id',
            auth()->id()
        )->first();

        $code = '';
        $ordonnance = null;
        $prescripteur = null;

        return view('espace.pharmacie_partenaire.index', compact(
            'profil',
            'code',
            'ordonnance',
            'prescripteur'
        ));
    }

    /**
     * Enregistrer une seule inscription par compte partenaire.
     */
    public function enregistrerProfil(Request $request)
    {
        $existant = PharmaciePartenaire::where(
            'user_id',
            auth()->id()
        )->first();

        if ($existant) {
            return redirect()
                ->route('partenaire.dashboard')
                ->with('success', 'Une inscription existe déjà pour ce compte.');
        }

        $data = $request->validate([
            'nom' => ['required', 'string', 'max:150'],
            'localisation' => ['required', 'string', 'max:255'],
            'numero_licence' => [
                'required',
                'string',
                'max:100',
                'unique:pharmacies_partenaires,numero_licence',
            ],
        ]);

        PharmaciePartenaire::create([
            'user_id' => auth()->id(),
            'nom' => $data['nom'],
            'localisation' => $data['localisation'],
            'numero_licence' => $data['numero_licence'],
            'statut' => 'en_attente',
        ]);

        return redirect()
            ->route('espace.partenaire')
            ->with(
                'success',
                'Inscription enregistrée. Elle sera utilisable après validation de l’administration.'
            );
    }

    /**
     * Vérifier qu'une pharmacie partenaire est validée.
     */
    private function profilActif(): PharmaciePartenaire
    {
        $profil = PharmaciePartenaire::where(
            'user_id',
            auth()->id()
        )->first();

        abort_unless(
            $profil && $profil->statut === 'active',
            403,
            'Votre pharmacie partenaire doit être validée avant de délivrer une ordonnance.'
        );

        return $profil;
    }

    /**
     * Rechercher une ordonnance avec son code unique.
     * Aucun dossier médical n'est chargé ici.
     */
    public function rechercherOrdonnance(Request $request)
    {
        $this->profilActif();

        $data = $request->validate([
            'code' => ['required', 'string', 'max:100'],
        ]);

        $code = trim($data['code']);

        $ordonnance = Ordonnance::with('medicaments')
            ->where('code_unique', $code)
            ->first();

        $prescripteur = $ordonnance
            ? User::find($ordonnance->soignant_id)
            : null;

        $profil = PharmaciePartenaire::where(
            'user_id',
            auth()->id()
        )->first();

        return view('espace.pharmacie_partenaire.index', compact(
            'profil',
            'code',
            'ordonnance',
            'prescripteur'
        ));
    }

    /**
     * Enregistrer une délivrance totale ou partielle.
     */
    public function enregistrerDelivrance(
        Request $request,
        Ordonnance $ordonnance
    ) {
        $profil = $this->profilActif();

        $data = $request->validate([
            'code' => ['required', 'string', 'max:100'],
            'quantites' => ['required', 'array'],
            'quantites.*' => [
                'nullable',
                'integer',
                'min:0',
                'max:100000',
            ],
        ]);

        DB::transaction(function () use (
            $ordonnance,
            $profil,
            $data
        ) {
            $ordonnanceVerrouillee = Ordonnance::whereKey(
                $ordonnance->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            if (!hash_equals(
                (string) $ordonnanceVerrouillee->code_unique,
                (string) $data['code']
            )) {
                throw ValidationException::withMessages([
                    'code' => 'Le code de cette ordonnance est incorrect.',
                ]);
            }

            if ($ordonnanceVerrouillee->statut === 'entierement_delivree') {
                throw ValidationException::withMessages([
                    'quantites' => 'Cette ordonnance a déjà été entièrement délivrée.',
                ]);
            }

            $ordonnanceVerrouillee->load('medicaments');

            $nombreLignes = 0;

            foreach ($ordonnanceVerrouillee->medicaments as $medicament) {
                $id = $medicament->id;

                $quantite = (int) ($data['quantites'][$id] ?? 0);

                if ($quantite === 0) {
                    continue;
                }

                $prescrite = (int) $medicament->pivot->quantite_prescrite;
                $dejaDelivree = (int) $medicament->pivot->quantite_delivree;
                $reste = max(0, $prescrite - $dejaDelivree);

                if ($quantite > $reste) {
                    throw ValidationException::withMessages([
                        'quantites' => "La quantité demandée dépasse le reste à délivrer pour {$medicament->nom}.",
                    ]);
                }

                $nouvelleQuantiteDelivree = $dejaDelivree + $quantite;

                $ordonnanceVerrouillee->medicaments()->updateExistingPivot(
                    $id,
                    [
                        'quantite_delivree' => $nouvelleQuantiteDelivree,
                    ]
                );

                DelivrancePartenaire::create([
                    'ordonnance_id' => $ordonnanceVerrouillee->id,
                    'medicament_id' => $id,
                    'pharmacie_partenaire_id' => $profil->id,
                    'user_id' => auth()->id(),
                    'quantite' => $quantite,
                    'quantite_avant' => $dejaDelivree,
                    'quantite_apres' => $nouvelleQuantiteDelivree,
                ]);

                $nombreLignes++;
            }

            if ($nombreLignes === 0) {
                throw ValidationException::withMessages([
                    'quantites' => 'Saisis au moins une quantité supérieure à zéro.',
                ]);
            }

            $ordonnanceVerrouillee->load('medicaments');

            $tousDelivres = $ordonnanceVerrouillee->medicaments->isNotEmpty()
                && $ordonnanceVerrouillee->medicaments->every(
                    fn ($medicament) =>
                        (int) $medicament->pivot->quantite_delivree
                        >= (int) $medicament->pivot->quantite_prescrite
                );

            $ordonnanceVerrouillee->statut = $tousDelivres
                ? 'entierement_delivree'
                : 'partiellement_delivree';

            $ordonnanceVerrouillee->save();
        });

        return redirect()
            ->route('partenaire.ordonnance.rechercher', [
                'code' => $data['code'],
            ])
            ->with(
                'success',
                'Délivrance enregistrée. Les quantités restantes sont mises à jour.'
            );
    }
}
