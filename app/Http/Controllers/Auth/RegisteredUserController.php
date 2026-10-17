<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\DossierPatient;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'telephone' => [
                'required',
                'string',
                'max:30',
                'unique:users,telephone',
            ],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        $nom = trim($validated['name']);
        $telephone = trim($validated['telephone']);

        $user = DB::transaction(function () use (
            $validated,
            $nom,
            $telephone
        ) {
            // Rechercher un dossier existant avant d'en créer un autre.
            $dossier = DossierPatient::whereRaw(
                'LOWER(nom_complet) = ?',
                [mb_strtolower($nom)]
            )
                ->where('telephone', $telephone)
                ->lockForUpdate()
                ->first();

            // Ne pas rattacher un dossier déjà lié à un autre compte.
            if ($dossier && $dossier->user_id !== null) {
                throw ValidationException::withMessages([
                    'telephone' =>
                        'Un dossier existe déjà et est lié à un compte. Contactez l’accueil pour vérifier votre identité et récupérer le bon accès.',
                ]);
            }

            // Créer le compte utilisateur.
            $user = User::create([
                'name' => $nom,
                'telephone' => $telephone,
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            // Garantir l'attribution du rôle Patient.
            $role = Role::firstOrCreate([
                'name' => 'patient',
                'guard_name' => 'web',
            ]);

            $user->assignRole($role);

            if ($dossier) {
                // Réutiliser le dossier existant s'il n'est lié à aucun compte.
                $dossier->update([
                    'user_id' => $user->id,
                    'email' => $user->email,
                ]);
            } else {
                // Générer un numéro de dossier unique.
                do {
                    $numero = 'ML-' . now()->format('Y')
                        . '-' . Str::upper(Str::random(8));
                } while (
                    DossierPatient::where(
                        'numero_dossier',
                        $numero
                    )->exists()
                );

                DossierPatient::create([
                    'numero_dossier' => $numero,
                    'user_id' => $user->id,
                    'created_by' => null,
                    'nom_complet' => $nom,
                    'telephone' => $telephone,
                    'email' => $user->email,
                    'date_naissance' => null,
                    'sexe' => null,
                    'adresse' => null,
                    'antecedents_medicaux' => null,
                    'allergies' => null,
                ]);
            }

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}