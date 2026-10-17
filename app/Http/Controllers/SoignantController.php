<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\DemandeAcces;
use App\Models\DossierPatient;
use App\Models\JournalAcces;
use App\Models\RendezVous;
use Illuminate\Http\Request;

class SoignantController extends Controller
{
    public function index()
    {
        $rendezVous = RendezVous::with('user')
            ->where('statut', 'confirme')
            ->orderBy('date_rendez_vous')
            ->get();

        $dossiers = DossierPatient::whereIn(
            'user_id',
            $rendezVous->pluck('user_id')->filter()->unique()
        )->get()->keyBy('user_id');

        $demandes = DemandeAcces::where(
            'soignant_id',
            auth()->id()
        )
            ->whereIn('dossier_patient_id', $dossiers->pluck('id'))
            ->orderByDesc('id')
            ->get()
            ->unique('dossier_patient_id')
            ->keyBy('dossier_patient_id');

        $consultations = Consultation::whereIn(
            'rendez_vous_id',
            $rendezVous->pluck('id')
        )
            ->whereNull('parent_id')
            ->orderByDesc('id')
            ->get()
            ->unique('rendez_vous_id')
            ->keyBy('rendez_vous_id');

        return view('espace.soignant.index', compact(
            'rendezVous',
            'dossiers',
            'demandes',
            'consultations'
        ));
    }

    public function demanderAcces(Request $request, RendezVous $rendezVous)
    {
        abort_unless(
            $rendezVous->statut === 'confirme',
            403,
            'Ce rendez-vous ne permet pas de demander cet accès.'
        );

        $data = $request->validate([
            'motif' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        $dossier = DossierPatient::where(
            'user_id',
            $rendezVous->user_id
        )->first();

        if (!$dossier) {
            return back()->with(
                'error',
                'Aucun dossier n’est relié à ce compte. L’accueil doit vérifier et rattacher le dossier.'
            );
        }

        $derniereDemande = DemandeAcces::where(
            'dossier_patient_id',
            $dossier->id
        )
            ->where('soignant_id', auth()->id())
            ->latest('id')
            ->first();

        if ($derniereDemande?->statut === 'accepte') {
            return back()->with(
                'success',
                'Vous avez déjà l’autorisation d’accès pour ce dossier.'
            );
        }

        if ($derniereDemande?->statut === 'en_attente') {
            return back()->with(
                'warning',
                'Votre demande est déjà en attente de réponse du patient.'
            );
        }

        $demande = DemandeAcces::create([
            'dossier_patient_id' => $dossier->id,
            'soignant_id' => auth()->id(),
            'motif' => $data['motif'],
            'statut' => 'en_attente',
        ]);

        JournalAcces::create([
            'dossier_patient_id' => $dossier->id,
            'acteur_id' => auth()->id(),
            'action' => 'demande_acces_envoyee',
            'motif' => $demande->motif,
            'adresse_ip' => $request->ip(),
        ]);

        return back()->with(
            'success',
            'Demande envoyée. Le dossier médical restera inaccessible jusqu’à la réponse du patient.'
        );
    }

    public function consultation(RendezVous $rendezVous)
    {
        abort_unless(
            $rendezVous->statut === 'confirme',
            403,
            'Le rendez-vous doit être confirmé.'
        );

        $dossier = DossierPatient::where(
            'user_id',
            $rendezVous->user_id
        )->firstOrFail();

        $autorisation = DemandeAcces::where(
            'dossier_patient_id',
            $dossier->id
        )
            ->where('soignant_id', auth()->id())
            ->where('statut', 'accepte')
            ->exists();

        abort_unless(
            $autorisation,
            403,
            'Le patient doit autoriser votre accès avant l’ouverture de la consultation.'
        );

        $consultation = Consultation::where(
            'rendez_vous_id',
            $rendezVous->id
        )
            ->whereNull('parent_id')
            ->first();

        if (
            $consultation &&
            $consultation->soignant_id !== auth()->id()
        ) {
            abort(
                403,
                'Cette consultation est déjà prise en charge par un autre professionnel.'
            );
        }

        if (!$consultation) {
            $consultation = Consultation::create([
                'dossier_patient_id' => $dossier->id,
                'rendez_vous_id' => $rendezVous->id,
                'soignant_id' => auth()->id(),
                'symptomes' => $rendezVous->motif,
                'est_cloture' => false,
            ]);
        }

        JournalAcces::create([
            'dossier_patient_id' => $dossier->id,
            'acteur_id' => auth()->id(),
            'action' => 'consultation_ouverte',
            'motif' => 'Ouverture de la consultation liée au rendez-vous '
                . $rendezVous->id,
            'adresse_ip' => request()->ip(),
        ]);

        return view('espace.soignant.consultation', compact(
            'dossier',
            'rendezVous',
            'consultation'
        ));
    }

    public function enregistrer(
        Request $request,
        Consultation $consultation
    ) {
        abort_unless(
            $consultation->soignant_id === auth()->id(),
            403
        );

        abort_if(
            $consultation->est_cloture,
            403,
            'Cette consultation est clôturée et ne peut plus être modifiée.'
        );

        $data = $request->validate([
            'action' => ['required', 'in:sauvegarder,cloturer'],
            'symptomes' => ['required', 'string', 'min:2', 'max:5000'],
            'diagnostic' => ['nullable', 'string', 'max:5000'],
            'partie_visible_patient' => ['nullable', 'string', 'max:10000'],
            'notes_internes' => ['nullable', 'string', 'max:10000'],
        ]);

        if ($data['action'] === 'cloturer') {
            $request->validate([
                'diagnostic' => ['required', 'string', 'min:2', 'max:5000'],
                'partie_visible_patient' => [
                    'required',
                    'string',
                    'min:2',
                    'max:10000',
                ],
            ]);
        }

        $action = $data['action'];
        unset($data['action']);

        $cloture = $action === 'cloturer';

        $consultation->update([
            ...$data,
            'est_cloture' => $cloture,
            'signe_at' => $cloture ? now() : null,
            'signature_nom' => $cloture ? auth()->user()->name : null,
            'signature_role' => $cloture
                ? auth()->user()->getRoleNames()->first()
                : null,
        ]);

        JournalAcces::create([
            'dossier_patient_id' => $consultation->dossier_patient_id,
            'acteur_id' => auth()->id(),
            'action' => $cloture
                ? 'consultation_signee_et_cloturee'
                : 'consultation_brouillon_enregistre',
            'motif' => $cloture
                ? 'Signature et clôture de la consultation.'
                : 'Enregistrement du brouillon de consultation.',
            'adresse_ip' => $request->ip(),
        ]);

        return redirect()
            ->route('soignant.consultation', $consultation->rendez_vous_id)
            ->with(
                'success',
                $cloture
                    ? 'Consultation signée et clôturée. Elle ne peut plus être modifiée.'
                    : 'Brouillon de consultation enregistré.'
            );
    }
}