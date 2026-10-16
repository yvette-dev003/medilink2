<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccueilController extends Controller
{
    public function index()
    {
        $demandes = RendezVous::with('user')
            ->where('statut', 'a_valider')
            ->orderBy('date_rendez_vous')
            ->get();

        return view('espace.accueil.index', compact('demandes'));
    }

    public function valider(Request $request, RendezVous $rendezVous)
    {
        if ($rendezVous->statut !== 'a_valider') {
            return back()->with('error', 'Cette demande a déjà été traitée.');
        }

        $data = $request->validate([
            'service_confirme' => [
                'required',
                Rule::in([
                    'Médecine générale',
                    'Maternité',
                    'Médecine interne',
                    'Dermatologie',
                    'Ophtalmologie',
                ]),
            ],
        ]);

        $rendezVous->update([
            'service_confirme' => $data['service_confirme'],
            'statut' => 'confirme',
        ]);

        return back()->with(
            'success',
            'Le rendez-vous a été confirmé avec succès.'
        );
    }

    public function refuser(RendezVous $rendezVous)
    {
        if ($rendezVous->statut !== 'a_valider') {
            return back()->with('error', 'Cette demande a déjà été traitée.');
        }

        $rendezVous->update([
            'statut' => 'refuse',
        ]);

        return back()->with(
            'success',
            'La demande de rendez-vous a été refusée.'
        );
    }
}