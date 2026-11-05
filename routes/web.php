<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\DossierPatientController;
use App\Http\Controllers\SoignantController;
use App\Http\Controllers\OrdonnanceController;
use App\Http\Controllers\PharmacienController;
use App\Http\Controllers\PharmaciePartenaireController;
use App\Http\Controllers\ValidationPharmaciePartenaireController;
use App\Http\Controllers\CaisseController;
use App\Http\Controllers\BoutiqueController;
use App\Http\Controllers\PharmacieBoutiqueController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        $user = auth()->user();

        $destinations = [
            'patient' => 'espace.patient',
            'agent_accueil' => 'espace.accueil',
            'agent_caisse' => 'espace.caisse',
            'soignant' => 'espace.soignant',
            'pharmacien_hospitalier' => 'espace.pharmacie',
            'pharmacie_partenaire' => 'espace.partenaire',
            'chef_service' => 'espace.chef',
            'admin_general' => 'espace.admin',
        ];

        foreach ($destinations as $role => $routeName) {
            if ($user->hasRole($role)) {
                return redirect()->route($routeName);
            }
        }

        abort(403, 'Aucun rôle MediLink attribué à ce compte.');
    })->name('dashboard');

    Route::get('/espace/patient', [
        PatientController::class,
        'index',
    ])->middleware('role:patient')
    ->name('espace.patient');

    Route::get('/espace/patient/rendez-vous', [
        PatientController::class,
        'createRendezVous',
    ])->middleware('role:patient')
    ->name('patient.rendez-vous');

    Route::post('/espace/patient/rendez-vous', [
        PatientController::class,
        'storeRendezVous',
    ])->middleware('role:patient')
    ->name('patient.rendez-vous.store');

    Route::get('/espace/patient/dossier', [
    \App\Http\Controllers\PatientController::class,
    'dossier',
])->middleware('role:patient')->name('patient.dossier');

    Route::get('/espace/accueil', [
        AccueilController::class,
        'index',
    ])->middleware('role:agent_accueil')
    ->name('espace.accueil');

    Route::post('/espace/accueil/rendez-vous/{rendezVous}/valider', [
        AccueilController::class,
        'valider',
    ])->middleware('role:agent_accueil')
    ->name('accueil.rendez-vous.valider');

    Route::post('/espace/accueil/rendez-vous/{rendezVous}/refuser', [
        AccueilController::class,
        'refuser',
    ])->middleware('role:agent_accueil')
    ->name('accueil.rendez-vous.refuser');

    Route::view('/espace/caisse', 'espace.role', [
        'titre' => 'Espace Caisse',
    ])->middleware('role:agent_caisse')->name('espace.caisse');

    Route::get('/espace/soignant', [
        SoignantController::class,
        'index',
    ])->middleware('role:soignant')
    ->name('espace.soignant');

    Route::get('/espace/pharmacie-hospitaliere', [
        PharmacienController::class,
        'index',
    ])->middleware('role:pharmacien_hospitalier')
    ->name('espace.pharmacie');

    Route::get(
        '/espace/pharmacie-hospitaliere/ordonnance',
        [PharmacienController::class, 'verifierOrdonnance']
    )->middleware('role:pharmacien_hospitalier')
    ->name('pharmacie.ordonnance.verifier');

    Route::post(
        '/espace/pharmacie-hospitaliere/ordonnance/{ordonnance}/delivrer',
        [PharmacienController::class, 'delivrerOrdonnance']
    )->middleware('role:pharmacien_hospitalier')
    ->name('pharmacie.ordonnance.delivrer');


    // ESPACE PHARMACIE PARTENAIRE

    Route::get(
        '/espace/partenaire',
        [PharmaciePartenaireController::class, 'index']
    )->middleware(['auth', 'role:pharmacie_partenaire'])
    ->name('espace.partenaire');


    Route::post(
        '/espace/partenaire/profil',
        [PharmaciePartenaireController::class, 'enregistrerProfil']
    )->middleware(['auth', 'role:pharmacie_partenaire'])
    ->name('partenaire.profil.store');


    Route::get(
        '/espace/partenaire/ordonnance',
        [PharmaciePartenaireController::class, 'rechercherOrdonnance']
    )->middleware(['auth', 'role:pharmacie_partenaire'])
    ->name('partenaire.ordonnance.rechercher');


    Route::post(
        '/espace/partenaire/ordonnance/{ordonnance}/delivrer',
        [PharmaciePartenaireController::class, 'enregistrerDelivrance']
    )->middleware(['auth', 'role:pharmacie_partenaire'])
    ->name('partenaire.ordonnance.delivrer');

    Route::view('/espace/chef-service', 'espace.role', [
        'titre' => 'Espace Chef de Service',
    ])->middleware('role:chef_service')->name('espace.chef');

    Route::view('/espace/administration', 'espace.role', [
        'titre' => 'Administration Générale',
    ])->middleware('role:admin_general')->name('espace.admin');

    Route::get('/profile', [
        ProfileController::class,
        'edit',
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update',
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy',
    ])->name('profile.destroy');
});

Route::middleware(['auth', 'role:agent_accueil'])->group(function () {
    Route::get('/espace/accueil/dossiers', [
        DossierPatientController::class,
        'index',
    ])->name('accueil.dossiers');

    Route::post('/espace/accueil/dossiers', [
        DossierPatientController::class,
        'store',
    ])->name('accueil.dossiers.store');
});

    Route::post('/espace/soignant/rendez-vous/{rendezVous}/demander-acces', [
        SoignantController::class,
        'demanderAcces',
    ])->middleware('role:soignant')
    ->name('soignant.acces.demander');

    Route::get('/espace/soignant/rendez-vous/{rendezVous}/consultation', [
        SoignantController::class,
        'consultation',
    ])->middleware('role:soignant')
    ->name('soignant.consultation');

    Route::post('/espace/soignant/consultations/{consultation}', [
        SoignantController::class,
        'enregistrer',
    ])->middleware('role:soignant')
    ->name('soignant.consultation.enregistrer');

    Route::patch('/espace/patient/demandes-acces/{demandeAcces}', [
        \App\Http\Controllers\PatientController::class,
        'repondreDemandeAcces',
    ])->middleware('role:patient')
    ->name('patient.acces.repondre');

    Route::get('/espace/soignant/consultations/{consultation}/ordonnance', [
        OrdonnanceController::class,
        'create',
    ])->middleware('role:soignant')
    ->name('soignant.ordonnance.create');

    Route::post('/espace/soignant/consultations/{consultation}/ordonnance', [
        OrdonnanceController::class,
        'store',
    ])->middleware('role:soignant')
    ->name('soignant.ordonnance.store');

    Route::get('/espace/soignant/ordonnances/{ordonnance}/pdf', [
        OrdonnanceController::class,
        'pdfSoignant',
    ])->middleware('role:soignant')
    ->name('soignant.ordonnance.pdf');

    Route::get('/espace/patient/ordonnances/{ordonnance}/pdf', [
        OrdonnanceController::class,
        'pdfPatient',
    ])->middleware('role:patient')
    ->name('patient.ordonnances.pdf');

    Route::post('/espace/pharmacie-hospitaliere/stock', [
        PharmacienController::class,
        'storeLot',
    ])->middleware('role:pharmacien_hospitalier')
    ->name('pharmacie.stock.store');

    
    // VALIDATION DES PHARMACIES PARTENAIRES
    Route::middleware(['auth', 'role:admin_general'])
        ->prefix('espace/admin')
        ->name('admin.')
        ->group(function () {

            Route::get(
                '/pharmacies-partenaires',
                [ValidationPharmaciePartenaireController::class, 'index']
            )->name('pharmacies-partenaires.index');

            Route::patch(
                '/pharmacies-partenaires/{pharmaciePartenaire}/valider',
                [ValidationPharmaciePartenaireController::class, 'valider']
            )->name('pharmacies-partenaires.valider');

            Route::patch(
                '/pharmacies-partenaires/{pharmaciePartenaire}/refuser',
                [ValidationPharmaciePartenaireController::class, 'refuser']
            )->name('pharmacies-partenaires.refuser');

        });

        
    // ESPACE CAISSE - AGENT DE CAISSE

    Route::middleware(['auth', 'role:agent_caisse'])
        ->prefix('espace/caisse')
        ->name('caisse.')
        ->group(function () {

            Route::get(
                '/paiements',
                [CaisseController::class, 'index']
            )->name('paiements.index');

            Route::post(
                '/paiements',
                [CaisseController::class, 'enregistrerEspeces']
            )->name('paiements.store');

            Route::get(
                '/factures/{paiement}/pdf',
                [CaisseController::class, 'facture']
            )->name('paiements.facture');

        });

    /*
    |--------------------------------------------------------------------------
    | BOUTIQUE MEDILINK
    |--------------------------------------------------------------------------
    */

    Route::middleware(['auth', 'role:patient'])
        ->prefix('boutique')
        ->name('boutique.')
        ->group(function () {

            Route::get('/', [BoutiqueController::class, 'index'])
                ->name('index');

            Route::get('/panier', [BoutiqueController::class, 'panier'])
                ->name('panier');

            Route::post('/panier/ajouter', [BoutiqueController::class, 'ajouterAuPanier'])
                ->name('panier.ajouter');

            Route::post('/panier/retirer/{produitId}', [BoutiqueController::class, 'retirerDuPanier'])
                ->name('panier.retirer');

            Route::post('/commander', [BoutiqueController::class, 'commander'])
                ->name('commander');
        });

        /*
|--------------------------------------------------------------------------
| GESTION DE LA BOUTIQUE PAR LE PHARMACIEN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pharmacien_hospitalier'])
    ->prefix('espace/pharmacie/boutique')
    ->name('pharmacie.boutique.')
    ->group(function () {

        Route::get('/', [PharmacieBoutiqueController::class, 'index'])
            ->name('index');

        Route::post('/produits', [PharmacieBoutiqueController::class, 'storeProduit'])
            ->name('produits.store');

        Route::patch('/produits/{produit}', [PharmacieBoutiqueController::class, 'updateProduit'])
            ->name('produits.update');

        Route::post('/commandes/{commande}/paiement', [PharmacieBoutiqueController::class, 'confirmerPaiement'])
            ->name('commandes.paiement');

        Route::post('/commandes/{commande}/preparer', [PharmacieBoutiqueController::class, 'preparer'])
            ->name('commandes.preparer');

        Route::post('/commandes/{commande}/prete', [PharmacieBoutiqueController::class, 'marquerPrete'])
            ->name('commandes.prete');

        Route::post('/commandes/{commande}/terminer', [PharmacieBoutiqueController::class, 'terminer'])
            ->name('commandes.terminer');

        Route::post('/commandes/{commande}/annuler', [PharmacieBoutiqueController::class, 'annuler'])
            ->name('commandes.annuler');
    });

require __DIR__.'/auth.php';