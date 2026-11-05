<?php

namespace App\Http\Controllers;

use App\Models\ProduitBoutique;
use App\Models\CommandeBoutique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BoutiqueController extends Controller
{
    /**
     * Afficher le catalogue.
     */
    public function index(Request $request)
    {
        $produits = ProduitBoutique::query()
            ->where('actif', true)
            ->where('sans_ordonnance', true)
            ->where('stock', '>', 0)
            ->when($request->filled('categorie'), function ($query) use ($request) {
                $query->where('categorie', $request->categorie);
            })
            ->when($request->filled('recherche'), function ($query) use ($request) {
                $query->where('nom', 'like', '%' . $request->recherche . '%');
            })
            ->orderBy('categorie')
            ->orderBy('nom')
            ->get();

        $nombreArticles = array_sum(
            session()->get('panier_boutique', [])
        );

        return view('boutique.index', compact(
            'produits',
            'nombreArticles'
        ));
    }

    /**
     * Ajouter un produit au panier.
     */
    public function ajouterAuPanier(Request $request)
    {
        $data = $request->validate([
            'produit_id' => ['required', 'integer', 'exists:produits_boutique,id'],
            'quantite' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $produit = ProduitBoutique::where('id', $data['produit_id'])
            ->where('actif', true)
            ->where('sans_ordonnance', true)
            ->firstOrFail();

        $panier = session()->get('panier_boutique', []);

        $quantite = (int) ($panier[$produit->id] ?? 0)
            + (int) $data['quantite'];

        if ($quantite > $produit->stock) {
            throw ValidationException::withMessages([
                'quantite' => 'Stock insuffisant pour ce produit.',
            ]);
        }

        $panier[$produit->id] = $quantite;

        session()->put('panier_boutique', $panier);

        return redirect()
            ->route('boutique.panier')
            ->with('success', 'Produit ajouté au panier.');
    }

    /**
     * Afficher le panier.
     */
    public function panier()
    {
        $panier = session()->get('panier_boutique', []);

        $articles = collect($panier)->map(function ($quantite, $id) {
            $produit = ProduitBoutique::where('id', $id)
                ->where('sans_ordonnance', true)
                ->first();

            if (!$produit) {
                return null;
            }

            return [
                'produit' => $produit,
                'quantite' => (int) $quantite,
                'sous_total' => (float) $produit->prix * (int) $quantite,
            ];
        })->filter()->values();

        $total = $articles->sum('sous_total');

        return view('boutique.panier', compact(
            'articles',
            'total'
        ));
    }

    /**
     * Retirer un produit du panier.
     */
    public function retirerDuPanier(int $produitId)
    {
        $panier = session()->get('panier_boutique', []);

        unset($panier[$produitId]);

        session()->put('panier_boutique', $panier);

        return redirect()
            ->route('boutique.panier')
            ->with('success', 'Produit retiré du panier.');
    }

    /**
     * Enregistrer une commande.
     */
    public function commander(Request $request)
    {
        $data = $request->validate([
            'mode_retrait' => ['required', 'in:retrait,livraison'],
            'adresse_livraison' => ['required_if:mode_retrait,livraison', 'nullable', 'string', 'max:255'],
            'telephone_contact' => ['required', 'string', 'max:30'],
            'mode_paiement' => ['required', 'in:mtn_money,moov_money,carte'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $panier = session()->get('panier_boutique', []);

        if (empty($panier)) {
            throw ValidationException::withMessages([
                'panier' => 'Ton panier est vide.',
            ]);
        }

        $commande = DB::transaction(function () use ($panier, $data) {

            $articles = [];
            $total = 0;

            // Vérifier le stock avant d'enregistrer la commande.
            foreach ($panier as $produitId => $quantite) {

                $produit = ProduitBoutique::where('id', $produitId)
                    ->where('actif', true)
                    ->where('sans_ordonnance', true)
                    ->lockForUpdate()
                    ->first();

                $quantite = (int) $quantite;

                if (!$produit || $quantite < 1 || $produit->stock < $quantite) {
                    throw ValidationException::withMessages([
                        'panier' => 'Un produit est indisponible ou son stock est insuffisant. Vérifie ton panier.',
                    ]);
                }

                $prix = (float) $produit->prix;
                $sousTotal = $prix * $quantite;

                $total += $sousTotal;

                $articles[] = [
                    'produit' => $produit,
                    'quantite' => $quantite,
                    'prix' => $prix,
                    'sous_total' => $sousTotal,
                ];
            }

            $commande = CommandeBoutique::create([
                'user_id' => auth()->id(),
                'reference' => 'ML-BOUT-' . strtoupper(Str::random(10)),
                'statut' => 'en_attente',
                'mode_retrait' => $data['mode_retrait'],
                'adresse_livraison' => $data['adresse_livraison'] ?? null,
                'telephone_contact' => $data['telephone_contact'],
                'mode_paiement' => $data['mode_paiement'],
                'statut_paiement' => 'en_attente',
                'montant_total' => $total,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($articles as $article) {

                $produit = $article['produit'];

                $commande->lignes()->create([
                    'produit_boutique_id' => $produit->id,
                    'nom_produit' => $produit->nom,
                    'prix_unitaire' => $article['prix'],
                    'quantite' => $article['quantite'],
                    'sous_total' => $article['sous_total'],
                ]);

                // Réserver les quantités commandées.
                $produit->decrement('stock', $article['quantite']);
            }

            return $commande;
        });

        session()->forget('panier_boutique');

        return redirect()
            ->route('boutique.index')
            ->with('success', 'Commande enregistrée. Référence : ' . $commande->reference . '. Le paiement reste en attente de confirmation.');
    }
}