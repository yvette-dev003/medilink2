<?php

namespace App\Http\Controllers;

use App\Models\PharmaciePartenaire;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ValidationPharmaciePartenaireController extends Controller
{
    /**
     * Liste des pharmacies partenaires inscrites.
     */
    public function index(): View
    {
        $pharmacies = PharmaciePartenaire::with(['user', 'valideePar'])
            ->orderByRaw("
                CASE
                    WHEN statut = 'en_attente' THEN 0
                    WHEN statut = 'active' THEN 1
                    ELSE 2
                END
            ")
            ->latest()
            ->paginate(15);

        return view(
            'espace.admin.pharmacies-partenaires',
            compact('pharmacies')
        );
    }

    /**
     * Valider une inscription.
     */
    public function valider(
        PharmaciePartenaire $pharmaciePartenaire
    ): RedirectResponse {

        if ($pharmaciePartenaire->statut !== 'en_attente') {
            return back()->with(
                'success',
                'Cette inscription a déjà été traitée.'
            );
        }

        $pharmaciePartenaire->update([
            'statut' => 'active',
            'validee_at' => now(),
            'validee_par' => auth()->id(),
        ]);

        return back()->with(
            'success',
            'La pharmacie partenaire a été validée. Elle peut maintenant accéder au portail.'
        );
    }

    /**
     * Refuser une inscription.
     */
    public function refuser(
        PharmaciePartenaire $pharmaciePartenaire
    ): RedirectResponse {

        if ($pharmaciePartenaire->statut !== 'en_attente') {
            return back()->with(
                'success',
                'Cette inscription a déjà été traitée.'
            );
        }

        $pharmaciePartenaire->update([
            'statut' => 'refusee',
            'validee_at' => null,
            'validee_par' => auth()->id(),
        ]);

        return back()->with(
            'success',
            'L’inscription de cette pharmacie a été refusée.'
        );
    }
}
