<?php

namespace App\Http\Controllers;

use App\Models\CommandeBoutique;
use App\Models\ProduitBoutique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PharmacieBoutiqueController extends Controller
{
    /**
     * Tableau de bord de la boutique pour le pharmacien.
     */
    public function index()
    {
        $produits = ProduitBoutique::orderByDesc('created_at')->get();

        $commandes = CommandeBoutique::with(['user', 'lignes'])
            ->latest()
            ->get();

        return view('espace.pharmacie.boutique.index', compact(
            'produits',
            'commandes'
        ));
    }

    /**
     * Ajouter un produit sans ordonnance.
     */
    public function storeProduit(Request $request)
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:150'],
            'categorie' => ['required', 'in:hygiene,vitamines,bebe'],
            'description' => ['nullable', 'string', 'max:2000'],
            'prix' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        ProduitBoutique::create([
            'nom' => $data['nom'],
            'slug' => Str::slug($data['nom']) . '-' . Str::lower(Str::random(6)),
            'categorie' => $data['categorie'],
            'description' => $data['description'] ?? null,
            'prix' => $data['prix'],
            'stock' => $data['stock'],
            'sans_ordonnance' => true,
            'actif' => true,
        ]);

        return redirect()
            ->route('pharmacie.boutique.index')
            ->with('success', 'Produit ajouté à la boutique.');
    }

    /**
     * Modifier le prix, le stock et la visibilité d'un produit.
     */
    public function updateProduit(Request $request, ProduitBoutique $produit)
    {
        $data = $request->validate([
            'prix' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'actif' => ['nullable', 'boolean'],
        ]);

        $produit->update([
            'prix' => $data['prix'],
            'stock' => $data['stock'],
            'actif' => $request->boolean('actif'),
        ]);

        return redirect()
            ->route('pharmacie.boutique.index')
            ->with('success', 'Produit mis à jour.');
    }

    /**
     * Confirmer manuellement un paiement après vérification
     * sur la plateforme du prestataire.
     */
    public function confirmerPaiement(Request $request, CommandeBoutique $commande)
    {
        $data = $request->validate([
            'reference_transaction' => ['required', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($commande, $data) {
            $commande = CommandeBoutique::whereKey($commande->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $commande->statut !== 'en_attente' ||
                $commande->statut_paiement !== 'en_attente'
            ) {
                throw ValidationException::withMessages([
                    'paiement' => 'Cette commande ne peut plus recevoir de confirmation de paiement.',
                ]);
            }

            $commande->update([
                'statut_paiement' => 'paye',
                'reference_transaction' => $data['reference_transaction'],
            ]);
        });

        return redirect()
            ->route('pharmacie.boutique.index')
            ->with('success', 'Paiement marqué comme vérifié.');
    }

    /**
     * Démarrer la préparation après confirmation du paiement.
     */
    public function preparer(CommandeBoutique $commande)
    {
        if (
            $commande->statut !== 'en_attente' ||
            $commande->statut_paiement !== 'paye'
        ) {
            throw ValidationException::withMessages([
                'commande' => 'Vérifie d’abord le paiement avant de préparer cette commande.',
            ]);
        }

        $commande->update(['statut' => 'en_preparation']);

        return redirect()
            ->route('pharmacie.boutique.index')
            ->with('success', 'Préparation de la commande commencée.');
    }

    /**
     * Indiquer que la commande est prête.
     */
    public function marquerPrete(CommandeBoutique $commande)
    {
        if ($commande->statut !== 'en_preparation') {
            throw ValidationException::withMessages([
                'commande' => 'Cette commande doit être en préparation.',
            ]);
        }

        $commande->update(['statut' => 'prete']);

        return redirect()
            ->route('pharmacie.boutique.index')
            ->with('success', 'Commande marquée comme prête.');
    }

    /**
     * Terminer la commande après retrait ou livraison.
     */
    public function terminer(CommandeBoutique $commande)
    {
        if (
            $commande->statut !== 'prete' ||
            $commande->statut_paiement !== 'paye'
        ) {
            throw ValidationException::withMessages([
                'commande' => 'La commande doit être prête et payée avant sa remise.',
            ]);
        }

        $statutFinal = $commande->mode_retrait === 'livraison'
            ? 'livree'
            : 'retiree';

        $commande->update(['statut' => $statutFinal]);

        return redirect()
            ->route('pharmacie.boutique.index')
            ->with('success', 'Commande terminée.');
    }

    /**
     * Annuler une commande non payée et remettre les quantités en stock.
     */
    public function annuler(CommandeBoutique $commande)
    {
        DB::transaction(function () use ($commande) {
            $commande = CommandeBoutique::with('lignes')
                ->whereKey($commande->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($commande->statut, ['livree', 'retiree', 'annulee'], true)) {
                throw ValidationException::withMessages([
                    'commande' => 'Cette commande est déjà terminée ou annulée.',
                ]);
            }

            if ($commande->statut_paiement === 'paye') {
                throw ValidationException::withMessages([
                    'commande' => 'Le paiement est confirmé. Une procédure de remboursement doit être traitée avant l’annulation.',
                ]);
            }

            foreach ($commande->lignes as $ligne) {
                if ($ligne->produit_boutique_id) {
                    $produit = ProduitBoutique::whereKey($ligne->produit_boutique_id)
                        ->lockForUpdate()
                        ->first();

                    if ($produit) {
                        $produit->increment('stock', $ligne->quantite);
                    }
                }
            }

            $commande->update(['statut' => 'annulee']);
        });

        return redirect()
            ->route('pharmacie.boutique.index')
            ->with('success', 'Commande annulée et stock rétabli.');
    }
}