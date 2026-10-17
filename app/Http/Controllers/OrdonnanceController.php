<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\DemandeAcces;
use App\Models\JournalAcces;
use App\Models\Medicament;
use App\Models\Ordonnance;
use App\Models\DossierPatient;
use Barryvdh\DomPDF\Facade\Pdf;
use F9WebLtd\QrCode\Facades\QrCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrdonnanceController extends Controller
{
    public function create(Consultation $consultation)
    {
        abort_unless(
            (int) $consultation->soignant_id === (int) auth()->id(),
            403
        );

        abort_unless(
            $consultation->est_cloture,
            403,
            'La consultation doit être signée avant la génération de l’ordonnance.'
        );

        $ordonnanceExistante = Ordonnance::where(
            'consultation_id',
            $consultation->id
        )->first();

        if ($ordonnanceExistante) {
            return redirect()->route(
                'soignant.ordonnance.pdf',
                $ordonnanceExistante
            );
        }

        $consultation->load('dossier');

        $medicaments = Medicament::where('actif', true)
            ->orderBy('nom')
            ->get();

        return view(
            'espace.soignant.ordonnance',
            compact('consultation', 'medicaments')
        );
    }

    public function store(
        Request $request,
        Consultation $consultation
    ) {
        abort_unless(
            (int) $consultation->soignant_id === (int) auth()->id(),
            403
        );

        abort_unless(
            $consultation->est_cloture,
            403,
            'La consultation doit être signée avant la génération de l’ordonnance.'
        );

        $ordonnanceExistante = Ordonnance::where(
            'consultation_id',
            $consultation->id
        )->first();

        if ($ordonnanceExistante) {
            return redirect()->route(
                'soignant.ordonnance.pdf',
                $ordonnanceExistante
            );
        }

        $validated = $request->validate([
            'type' => [
                'required',
                Rule::in(['simple', 'renouvelable']),
            ],
            'renouvellements_max' => [
                'nullable',
                'required_if:type,renouvelable',
                'integer',
                'min:1',
                'max:12',
            ],
            'delai_min_renouvellement_jours' => [
                'nullable',
                'required_if:type,renouvelable',
                'integer',
                'min:1',
                'max:365',
            ],
        ]);

        // Ignorer les lignes de formulaire sans médicament sélectionné.
        $rows = collect($request->input('medicaments', []))
            ->filter(fn ($row) =>
                is_array($row) &&
                !empty($row['medicament_id'])
            )
            ->values()
            ->all();

        if (count($rows) === 0) {
            throw ValidationException::withMessages([
                'medicaments' => 'Sélectionnez au moins un médicament.',
            ]);
        }

        $items = Validator::make(
            ['medicaments' => $rows],
            [
                'medicaments' => ['required', 'array', 'min:1', 'max:10'],
                'medicaments.*.medicament_id' => [
                    'required',
                    'integer',
                    'distinct',
                    'exists:medicaments,id',
                ],
                'medicaments.*.posologie' => [
                    'required',
                    'string',
                    'min:2',
                    'max:255',
                ],
                'medicaments.*.quantite_prescrite' => [
                    'required',
                    'integer',
                    'min:1',
                    'max:10000',
                ],
                'medicaments.*.duree_jours' => [
                    'nullable',
                    'integer',
                    'min:1',
                    'max:365',
                ],
                'medicaments.*.instructions' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],
            ]
        )->validate()['medicaments'];

        $ids = collect($items)
            ->pluck('medicament_id')
            ->map(fn ($id) => (int) $id);

        $activeCount = Medicament::whereIn('id', $ids)
            ->where('actif', true)
            ->count();

        if ($activeCount !== $ids->unique()->count()) {
            throw ValidationException::withMessages([
                'medicaments' =>
                    'Un médicament sélectionné est inactif ou indisponible dans le catalogue.',
            ]);
        }

        $ordonnance = DB::transaction(function () use (
            $consultation,
            $validated,
            $items,
            $request
        ) {
            do {
                $code = Str::random(32);
            } while (
                Ordonnance::where('code_unique', $code)->exists()
            );

            $ordonnance = Ordonnance::create([
                'consultation_id' => $consultation->id,
                'dossier_patient_id' => $consultation->dossier_patient_id,
                'soignant_id' => auth()->id(),
                'code_unique' => $code,
                'type' => $validated['type'],
                'statut' => 'active',
                'renouvellements_max' => $validated['type'] === 'renouvelable'
                    ? $validated['renouvellements_max']
                    : null,
                'renouvellements_effectues' => 0,
                'delai_min_renouvellement_jours' =>
                    $validated['type'] === 'renouvelable'
                        ? $validated['delai_min_renouvellement_jours']
                        : null,
            ]);

            foreach ($items as $item) {
                $ordonnance->medicaments()->attach(
                    $item['medicament_id'],
                    [
                        'posologie' => $item['posologie'],
                        'quantite_prescrite' => $item['quantite_prescrite'],
                        'quantite_delivree' => 0,
                        'duree_jours' => $item['duree_jours'] ?? null,
                        'instructions' => $item['instructions'] ?? null,
                    ]
                );
            }

            JournalAcces::create([
                'dossier_patient_id' => $consultation->dossier_patient_id,
                'acteur_id' => auth()->id(),
                'action' => 'ordonnance_creee',
                'motif' => 'Création d’une ordonnance liée à la consultation '
                    . $consultation->id,
                'adresse_ip' => $request->ip(),
            ]);

            return $ordonnance;
        });

        return redirect()->route(
            'soignant.ordonnance.pdf',
            $ordonnance
        );
    }

    public function pdfPatient(Ordonnance $ordonnance)
    {
        $appartientAuPatient = DossierPatient::where(
            'user_id',
            auth()->id()
        )
            ->where('id', $ordonnance->dossier_patient_id)
            ->exists();

        abort_unless($appartientAuPatient, 403);

        JournalAcces::create([
            'dossier_patient_id' => $ordonnance->dossier_patient_id,
            'acteur_id' => auth()->id(),
            'action' => 'ordonnance_pdf_telechargee',
            'motif' => 'Téléchargement de sa propre ordonnance.',
            'adresse_ip' => request()->ip(),
        ]);

        return $this->genererPdf($ordonnance);
    }

    public function pdfSoignant(Ordonnance $ordonnance)
    {
        abort_unless(
            (int) $ordonnance->soignant_id === (int) auth()->id(),
            403
        );

        return $this->genererPdf($ordonnance);
    }

    private function genererPdf(Ordonnance $ordonnance)
    {
        $ordonnance->load([
            'dossier',
            'soignant',
            'consultation',
            'medicaments',
        ]);

        $svg = QrCode::format('svg')
            ->size(180)
            ->margin(1)
            ->generate($ordonnance->code_unique);

        $qrCodeDataUri = 'data:image/svg+xml;base64,'
            . base64_encode((string) $svg);

        return Pdf::loadView(
            'pdf.ordonnance',
            compact('ordonnance', 'qrCodeDataUri')
        )
            ->setPaper('a4')
            ->download('ordonnance-medilink-' . $ordonnance->id . '.pdf');
    }
}