<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\RendezVous;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CaisseController extends Controller
{
    /**
     * Tableau de bord de la caisse.
     */
    public function index()
    {
        $rendezVous = RendezVous::with('user')
            ->where(function ($query) {
                $query->whereNull('statut_paiement')
                    ->orWhere('statut_paiement', '!=', 'paye');
            })
            ->orderByDesc('date_rendez_vous')
            ->get();

        $paiements = Paiement::with(['user', 'rendezVous'])
            ->latest()
            ->limit(20)
            ->get();

        return view('espace.caisse.paiements.index', compact(
            'rendezVous',
            'paiements'
        ));
    }

    /**
     * Encaisser un paiement en espèces.
     */
    public function enregistrerEspeces(Request $request)
    {
        $data = $request->validate([
            'rendez_vous_id' => [
                'required',
                'integer',
                'exists:rendez_vous,id',
            ],
            'type_acte' => [
                'required',
                'in:consultation_simple,hospitalisation,chirurgie',
            ],
            'nature' => [
                'required',
                'in:integral,acompte,solde',
            ],
            'montant' => [
                'required',
                'numeric',
                'min:1',
                'max:999999999',
            ],
            'motif' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        if (
            $data['type_acte'] === 'consultation_simple'
            && $data['nature'] !== 'integral'
        ) {
            throw ValidationException::withMessages([
                'nature' => 'Une consultation simple doit être réglée intégralement.',
            ]);
        }

        if (
            in_array($data['type_acte'], ['hospitalisation', 'chirurgie'], true)
            && $data['nature'] === 'integral'
        ) {
            throw ValidationException::withMessages([
                'nature' => 'Pour une hospitalisation ou une chirurgie, sélectionne un acompte ou un solde.',
            ]);
        }

        DB::transaction(function () use ($data) {

            $rdv = RendezVous::whereKey($data['rendez_vous_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($rdv->statut_paiement === 'paye') {
                throw ValidationException::withMessages([
                    'rendez_vous_id' => 'Ce rendez-vous est déjà marqué comme payé.',
                ]);
            }

            $reference = 'ML-PAY-' . strtoupper(Str::random(12));

            Paiement::create([
                'user_id' => $rdv->user_id,
                'rendez_vous_id' => $rdv->id,
                'reference' => $reference,
                'type_acte' => $data['type_acte'],
                'nature' => $data['nature'],
                'mode' => 'especes',
                'montant' => $data['montant'],
                'statut' => 'paye',
                'enregistre_par' => auth()->id(),
                'motif' => $data['motif'] ?? 'Paiement en espèces à la caisse',
                'paye_at' => now(),
            ]);

            $rdv->montant_paye =
                (float) ($rdv->montant_paye ?? 0)
                + (float) $data['montant'];

            $rdv->statut_paiement = $data['nature'] === 'acompte'
                ? 'acompte'
                : 'paye';

            $rdv->save();
        });

        return redirect()
            ->route('caisse.paiements.index')
            ->with('success', 'Paiement enregistré avec succès.');
    }

    /**
     * Générer la facture PDF.
     */
    public function facture(Paiement $paiement)
    {
        $paiement->load(['user', 'rendezVous', 'agent']);

        $pdf = Pdf::loadView('pdf.facture-caisse', compact('paiement'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream(
            'facture-' . $paiement->reference . '.pdf'
        );
    }
}
