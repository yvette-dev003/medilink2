<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use Illuminate\Http\Request;
use App\Models\DossierPatient;
use App\Models\Consultation;
use App\Models\DemandeAcces;
use App\Models\JournalAcces;
use App\Models\Ordonnance;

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

        $dossierPatient = DossierPatient::where(
            'user_id',
            auth()->id()
        )->first();

        $demandesAcces = $dossierPatient
            ? DemandeAcces::with('soignant')
                ->where('dossier_patient_id', $dossierPatient->id)
                ->where('statut', 'en_attente')
                ->orderByDesc('created_at')
                ->get()
            : collect();

        return view('espace.patient.dashboard', compact(
            'totalRendezVous',
            'prochainRendezVous',
            'historique',
            'demandesAcces'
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

    public function dossier(Request $request)
    {
        $dossier = DossierPatient::where(
            'user_id',
            auth()->id()
        )->first();

        if ($dossier) {
            JournalAcces::create([
                'dossier_patient_id' => $dossier->id,
                'acteur_id' => auth()->id(),
                'action' => 'dossier_consulte_par_patient',
                'motif' => 'Consultation de son propre dossier.',
                'adresse_ip' => $request->ip(),
            ]);
        }

        $consultations = $dossier
            ? Consultation::where('dossier_patient_id', $dossier->id)
                ->where('est_cloture', true)
                ->whereNull('parent_id')
                ->orderByDesc('signe_at')
                ->get()
            : collect();

        $ordonnances = $dossier
            ? Ordonnance::with(['medicaments', 'soignant'])
                ->where('dossier_patient_id', $dossier->id)
                ->orderByDesc('created_at')
                ->get()
            : collect();    

        return view('espace.patient.dossier', compact(
            'dossier',
            'consultations',
            'ordonnances'
        ));
    }

    public function repondreDemandeAcces(
        Request $request,
        DemandeAcces $demandeAcces
    ) {
        $data = $request->validate([
            'decision' => ['required', 'in:accepte,refuse'],
        ]);

        $dossier = DossierPatient::where(
            'user_id',
            auth()->id()
        )->firstOrFail();

        abort_unless(
            $demandeAcces->dossier_patient_id === $dossier->id,
            403
        );

        abort_unless(
            $demandeAcces->statut === 'en_attente',
            409,
            'Cette demande a déjà reçu une réponse.'
        );

        $demandeAcces->update([
            'statut' => $data['decision'],
            'repondu_at' => now(),
        ]);

        JournalAcces::create([
            'dossier_patient_id' => $dossier->id,
            'acteur_id' => auth()->id(),
            'action' => 'demande_acces_' . $data['decision'],
            'motif' => $demandeAcces->motif,
            'adresse_ip' => $request->ip(),
        ]);

        return back()->with(
            'success',
            $data['decision'] === 'accepte'
                ? 'Vous avez autorisé ce professionnel à accéder à votre dossier.'
                : 'Vous avez refusé la demande d’accès.'
        );
    }
}