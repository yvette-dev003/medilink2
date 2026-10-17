<?php

namespace App\Http\Controllers;

use App\Models\DossierPatient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DossierPatientController extends Controller
{
    
    public function index(Request $request)
    {
        $request->validate([
            'numero_dossier' => ['nullable', 'string', 'max:50'],
            'nom' => ['nullable', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:30'],
        ]);

        $numero = trim((string) $request->query('numero_dossier', ''));
        $nom = trim((string) $request->query('nom', ''));
        $telephone = trim((string) $request->query('telephone', ''));

        $dossiers = collect();
        $searched = false;
        $searchMessage = null;

        // Priorité 1 : recherche par identité complète et téléphone.
        if ($nom !== '' && $telephone !== '') {
            $dossiers = DossierPatient::whereRaw(
                'LOWER(nom_complet) = ?',
                [mb_strtolower($nom)]
            )
                ->where('telephone', $telephone)
                ->get();

            $searched = true;
        }
        // Priorité 2 : recherche par numéro de dossier.
        elseif ($numero !== '') {
            $dossiers = DossierPatient::where(
                'numero_dossier',
                $numero
            )->get();

            $searched = true;
        }
        elseif ($nom !== '' || $telephone !== '') {
            $searchMessage =
                'Pour rechercher par identité, renseignez le nom complet et le véritable numéro de téléphone.';
        }

        return view('espace.accueil.dossiers', compact(
            'dossiers',
            'searched',
            'searchMessage',
            'numero',
            'nom',
            'telephone'
        ));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'nom_complet' => ['required', 'string', 'min:2', 'max:255'],
            'telephone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'date_naissance' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'sexe' => [
                'nullable',
                'in:Femme,Homme,Autre,Non renseigné',
            ],
            'adresse' => ['nullable', 'string', 'max:255'],
            'antecedents_medicaux' => ['nullable', 'string', 'max:5000'],
            'allergies' => ['nullable', 'string', 'max:3000'],
        ]);

        $data['nom_complet'] = trim($data['nom_complet']);
        $data['telephone'] = trim($data['telephone']);

        // Vérifier l'existence d'un dossier avant toute création.
        $existant = DossierPatient::whereRaw(
            'LOWER(nom_complet) = ?',
            [mb_strtolower($data['nom_complet'])]
        )
            ->where('telephone', $data['telephone'])
            ->first();

        if ($existant) {
            return redirect()
                ->route('accueil.dossiers', [
                    'numero_dossier' => $existant->numero_dossier,
                ])
                ->with(
                    'warning',
                    'Un dossier existe déjà pour ce nom et ce téléphone. Aucun doublon n’a été créé.'
                );
        }

        // Relier le dossier à un compte Patient existant si
        // l'adresse e-mail et le nom complet correspondent.
        $user = null;

        if (!empty($data['email'])) {
            $user = User::where('email', $data['email'])
                ->whereRaw(
                    'LOWER(name) = ?',
                    [mb_strtolower($data['nom_complet'])]
                )
                ->first();
        }

        // Générer un numéro de dossier unique.
        do {
            $numeroDossier = 'ML-' . now()->format('Y')
                . '-' . Str::upper(Str::random(8));
        } while (
            DossierPatient::where(
                'numero_dossier',
                $numeroDossier
            )->exists()
        );

        $dossier = DossierPatient::create([
            ...$data,
            'numero_dossier' => $numeroDossier,
            'user_id' => $user?->id,
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('accueil.dossiers', [
                'numero_dossier' => $dossier->numero_dossier,
            ])
            ->with(
                'success',
                'Dossier patient créé. Numéro : ' . $dossier->numero_dossier
            );
    }
}