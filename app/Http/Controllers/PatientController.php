<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use Illuminate\Http\Request;
use App\Models\DossierPatient;

class PatientController extends Controller
{
    public function index()
    {
        $query = RendezVous::where('user_id', auth()->id());

        $totalRendezVous = (clone $query)->count();

        $prochainRendezVous = (clone $query)
            ->where('date_rendez_vous', '>=', now())
            ->whereNotIn('statut', ['annule', 'refuse'])
            ->orderBy('date_rendez_vous')
            ->first();

        $historique = (clone $query)
            ->orderByDesc('date_rendez_vous')
            ->limit(5)
            ->get();

        return view('espace.patient.dashboard', compact(
            'totalRendezVous',
            'prochainRendezVous',
            'historique'
        ));
    }

    public function createRendezVous()
    {
        $rendezVous = RendezVous::where('user_id', auth()->id())
            ->orderByDesc('date_rendez_vous')
            ->get();

        return view('espace.patient.rendez-vous', compact('rendezVous'));
    }

    public function storeRendezVous(Request $request)
    {
        $data = $request->validate([
            'symptome_principal' => [
                'required',
                'in:fievre,grossesse,suivi_chronique,peau,vision,digestif,signes_graves',
            ],
            'date_rendez_vous' => [
                'required',
                'date',
                'after:now',
            ],
            'motif' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],
        ]);

        // Les signes graves nécessitent une évaluation urgente,
        // pas une réservation ordinaire.
        if ($data['symptome_principal'] === 'signes_graves') {
            return back()
                ->withInput()
                ->with(
                    'urgence',
                    'Ne réservez pas un rendez-vous différé pour ces signes. Rendez-vous immédiatement aux urgences ou contactez les services d’urgence locaux.'
                );
        }

        $services = [
            'fievre' => 'Médecine générale',
            'grossesse' => 'Maternité',
            'suivi_chronique' => 'Médecine interne',
            'peau' => 'Dermatologie',
            'vision' => 'Ophtalmologie',
            'digestif' => 'Médecine générale',
        ];

        RendezVous::create([
            'user_id' => auth()->id(),
            'service_suggere' => $services[$data['symptome_principal']],
            'service_confirme' => null,
            'date_rendez_vous' => $data['date_rendez_vous'],
            'motif' => $data['motif'],
            'symptomes' => [$data['symptome_principal']],
            'type_entree' => 'avec_rdv',
            'statut' => 'a_valider',
        ]);

        return redirect()
            ->route('patient.rendez-vous')
            ->with(
                'success',
                'Votre demande a été enregistrée. Le service proposé devra être validé par l’accueil avant confirmation.'
            );
    }

    public function dossier()
    {
        $dossier = DossierPatient::where(
            'user_id',
            auth()->id()
        )->first();

        return view('espace.patient.dossier', compact('dossier'));
    }
}