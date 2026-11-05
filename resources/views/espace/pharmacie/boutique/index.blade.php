<x-app-layout>
    <div class="min-h-screen bg-[#F7F5F0] py-10">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            <div class="rounded-2xl bg-[#0B4F6C] p-8 text-white">
                <p class="text-sm font-semibold uppercase tracking-widest text-teal-200">
                    MediLink — Pharmacie hospitalière
                </p>

                <h1 class="mt-3 text-3xl font-bold">
                    Gestion de la boutique
                </h1>

                <p class="mt-3 text-blue-100">
                    Gérez les produits sans ordonnance et les commandes des patients.
                </p>
            </div>

            @if(session('success'))
                <div class="rounded-lg bg-green-50 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-lg bg-red-50 p-4 text-red-700">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- AJOUT DE PRODUIT --}}
            <section class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="text-xl font-bold text-[#2A3B47]">
                    Ajouter un produit
                </h2>

                <form method="POST"
                      action="{{ route('pharmacie.boutique.produits.store') }}"
                      class="mt-5 grid gap-5 md:grid-cols-2">
                    @csrf

                    <div>
                        <label class="mb-2 block font-medium">Nom du produit</label>
                        <input type="text" name="nom" required
                               class="w-full rounded-lg border-gray-300">
                    </div>

                    <div>
                        <label class="mb-2 block font-medium">Catégorie</label>
                        <select name="categorie" required
                                class="w-full rounded-lg border-gray-300">
                            <option value="">Choisir</option>
                            <option value="hygiene">Hygiène</option>
                            <option value="vitamines">Vitamines</option>
                            <option value="bebe">Articles pour bébé</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block font-medium">Prix en FCFA</label>
                        <input type="number" name="prix" min="1" required
                               class="w-full rounded-lg border-gray-300">
                    </div>

                    <div>
                        <label class="mb-2 block font-medium">Quantité en stock</label>
                        <input type="number" name="stock" min="0" value="0" required
                               class="w-full rounded-lg border-gray-300">
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-2 block font-medium">Description</label>
                        <textarea name="description" rows="3"
                                  class="w-full rounded-lg border-gray-300"></textarea>
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit"
                                class="rounded-lg bg-[#0B4F6C] px-6 py-3 font-semibold text-white">
                            Ajouter le produit
                        </button>
                    </div>
                </form>
            </section>

            {{-- CATALOGUE --}}
            <section class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="text-xl font-bold text-[#2A3B47]">
                    Catalogue et stocks
                </h2>

                <div class="mt-5 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#F7F5F0]">
                            <tr>
                                <th class="p-3">Produit</th>
                                <th class="p-3">Catégorie</th>
                                <th class="p-3">Prix</th>
                                <th class="p-3">Stock</th>
                                <th class="p-3">Visible</th>
                                <th class="p-3">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">
                            @forelse($produits as $produit)
                                <tr>
                                    <form method="POST"
                                          action="{{ route('pharmacie.boutique.produits.update', $produit) }}">
                                        @csrf
                                        @method('PATCH')

                                        <td class="p-3 font-semibold">
                                            {{ $produit->nom }}
                                        </td>

                                        <td class="p-3">
                                            {{ ucfirst($produit->categorie) }}
                                        </td>

                                        <td class="p-3">
                                            <input type="number" name="prix"
                                                   value="{{ $produit->prix }}"
                                                   min="1" required
                                                   class="w-24 rounded border-gray-300">
                                        </td>

                                        <td class="p-3">
                                            <input type="number" name="stock"
                                                   value="{{ $produit->stock }}"
                                                   min="0" required
                                                   class="w-20 rounded border-gray-300">
                                        </td>

                                        <td class="p-3">
                                            <input type="checkbox" name="actif" value="1"
                                                   @checked($produit->actif)>
                                        </td>

                                        <td class="p-3">
                                            <button type="submit"
                                                    class="rounded bg-[#159A8A] px-3 py-2 text-white">
                                                Enregistrer
                                            </button>
                                        </td>
                                    </form>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-5 text-center text-gray-500">
                                        Aucun produit enregistré.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- COMMANDES --}}
            <section class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="text-xl font-bold text-[#2A3B47]">
                    Commandes des patients
                </h2>

                <div class="mt-5 space-y-5">
                    @forelse($commandes as $commande)
                        <article class="rounded-xl border p-5">

                            <div class="flex flex-wrap justify-between gap-3">
                                <div>
                                    <h3 class="font-bold text-[#0B4F6C]">
                                        {{ $commande->reference }}
                                    </h3>

                                    <p class="mt-1 text-sm text-gray-600">
                                        Patient :
                                        {{ $commande->user?->name ?? 'Indisponible' }}
                                    </p>

                                    <p class="text-sm text-gray-600">
                                        Téléphone : {{ $commande->telephone_contact }}
                                    </p>

                                    <p class="text-sm text-gray-600">
                                        Mode :
                                        {{ ucfirst($commande->mode_retrait) }}
                                    </p>

                                    @if($commande->mode_retrait === 'livraison')
                                        <p class="text-sm text-gray-600">
                                            Adresse : {{ $commande->adresse_livraison }}
                                        </p>
                                    @endif
                                </div>

                                <div class="font-bold text-[#0B4F6C]">
                                    {{ number_format((float) $commande->montant_total, 0, ',', ' ') }}
                                    FCFA
                                </div>
                            </div>

                            <div class="mt-4 rounded-lg bg-[#F7F5F0] p-4">
                                <p class="mb-2 font-semibold">Produits commandés</p>

                                @foreach($commande->lignes as $ligne)
                                    <p class="text-sm">
                                        {{ $ligne->nom_produit }}
                                        — {{ $ligne->quantite }} ×
                                        {{ number_format((float) $ligne->prix_unitaire, 0, ',', ' ') }}
                                        FCFA
                                    </p>
                                @endforeach
                            </div>

                            <div class="mt-4 flex flex-wrap gap-2 text-sm">
                                <span class="rounded-full bg-blue-50 px-3 py-2 text-blue-800">
                                    Commande : {{ $commande->statut }}
                                </span>

                                <span class="rounded-full bg-amber-50 px-3 py-2 text-amber-800">
                                    Paiement : {{ $commande->statut_paiement }}
                                </span>
                            </div>

                            <div class="mt-5 flex flex-wrap gap-3">

                                @if($commande->statut === 'en_attente' && $commande->statut_paiement === 'en_attente')
                                    <form method="POST"
                                          action="{{ route('pharmacie.boutique.commandes.paiement', $commande) }}"
                                          class="flex flex-wrap gap-2">
                                        @csrf

                                        <input type="text"
                                               name="reference_transaction"
                                               required
                                               placeholder="Référence de transaction vérifiée"
                                               class="rounded-lg border-gray-300">

                                        <button class="rounded-lg bg-[#159A8A] px-4 py-2 text-white">
                                            Confirmer le paiement
                                        </button>
                                    </form>
                                @endif

                                @if($commande->statut === 'en_attente' && $commande->statut_paiement === 'paye')
                                    <form method="POST"
                                          action="{{ route('pharmacie.boutique.commandes.preparer', $commande) }}">
                                        @csrf
                                        <button class="rounded-lg bg-[#0B4F6C] px-4 py-2 text-white">
                                            Commencer la préparation
                                        </button>
                                    </form>
                                @endif

                                @if($commande->statut === 'en_preparation')
                                    <form method="POST"
                                          action="{{ route('pharmacie.boutique.commandes.prete', $commande) }}">
                                        @csrf
                                        <button class="rounded-lg bg-[#159A8A] px-4 py-2 text-white">
                                            Marquer comme prête
                                        </button>
                                    </form>
                                @endif

                                @if($commande->statut === 'prete')
                                    <form method="POST"
                                          action="{{ route('pharmacie.boutique.commandes.terminer', $commande) }}">
                                        @csrf
                                        <button class="rounded-lg bg-[#0B4F6C] px-4 py-2 text-white">
                                            Confirmer la remise
                                        </button>
                                    </form>
                                @endif

                                @if(!in_array($commande->statut, ['livree', 'retiree', 'annulee'], true) && $commande->statut_paiement !== 'paye')
                                    <form method="POST"
                                          action="{{ route('pharmacie.boutique.commandes.annuler', $commande) }}"
                                          onsubmit="return confirm('Confirmer l’annulation ?')">
                                        @csrf
                                        <button class="rounded-lg bg-red-50 px-4 py-2 text-red-700">
                                            Annuler
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </article>
                    @empty
                        <p class="rounded-lg bg-[#F7F5F0] p-5 text-center text-gray-500">
                            Aucune commande pour le moment.
                        </p>
                    @endforelse
                </div>
            </section>

        </div>
    </div>
</x-app-layout>