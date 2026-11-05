<x-app-layout>
    <div class="min-h-screen bg-[#F7F5F0] py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8 rounded-2xl bg-[#0B4F6C] p-8 text-white">
                <p class="text-sm font-semibold uppercase tracking-widest text-teal-200">
                    MediLink
                </p>

                <h1 class="mt-3 text-3xl font-bold">
                    Boutique de la pharmacie
                </h1>

                <p class="mt-3 max-w-2xl text-blue-100">
                    Retrouvez nos produits d'hygiène, vitamines et articles
                    pour bébé en quelques clics.
                </p>

                <a href="{{ route('boutique.panier') }}"
                   class="mt-6 inline-flex rounded-lg bg-white px-5 py-3 font-semibold text-[#0B4F6C] hover:bg-gray-100">
                    Mon panier ({{ $nombreArticles }})
                </a>
            </div>

            @if(session('success'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="mb-8 rounded-xl bg-white p-5 shadow-sm">
                <form method="GET" action="{{ route('boutique.index') }}"
                      class="grid gap-4 md:grid-cols-3">

                    <input
                        type="text"
                        name="recherche"
                        value="{{ request('recherche') }}"
                        placeholder="Rechercher un produit..."
                        class="rounded-lg border-gray-300 focus:border-[#159A8A] focus:ring-[#159A8A]"
                    >

                    <select name="categorie"
                            class="rounded-lg border-gray-300 focus:border-[#159A8A] focus:ring-[#159A8A]">
                        <option value="">Toutes les catégories</option>
                        <option value="hygiene" @selected(request('categorie') === 'hygiene')>Hygiène</option>
                        <option value="vitamines" @selected(request('categorie') === 'vitamines')>Vitamines</option>
                        <option value="bebe" @selected(request('categorie') === 'bebe')>Articles pour bébé</option>
                    </select>

                    <button type="submit"
                            class="rounded-lg bg-[#159A8A] px-5 py-3 font-semibold text-white hover:bg-[#117c70]">
                        Rechercher
                    </button>
                </form>
            </div>

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-[#2A3B47]">
                    Nos produits disponibles
                </h2>
                <p class="mt-1 text-gray-500">
                    Produits disponibles sans ordonnance.
                </p>
            </div>

            @if($produits->isEmpty())
                <div class="rounded-xl bg-white p-10 text-center shadow-sm">
                    <p class="text-lg font-semibold text-[#2A3B47]">
                        Aucun produit disponible pour le moment.
                    </p>
                    <p class="mt-2 text-gray-500">
                        Revenez consulter notre boutique prochainement.
                    </p>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($produits as $produit)
                        <div class="overflow-hidden rounded-xl bg-white shadow-sm">

                            <div class="flex h-48 items-center justify-center bg-[#E8F1F2]">
                                @if($produit->image)
                                    <img src="{{ asset('storage/' . $produit->image) }}"
                                         alt="{{ $produit->nom }}"
                                         class="h-full w-full object-cover">
                                @else
                                    <span class="text-6xl">🛍️</span>
                                @endif
                            </div>

                            <div class="p-5">
                                <span class="rounded-full bg-[#E5F4F1] px-3 py-1 text-xs font-semibold text-[#117c70]">
                                    {{ ucfirst($produit->categorie) }}
                                </span>

                                <h3 class="mt-4 text-lg font-bold text-[#2A3B47]">
                                    {{ $produit->nom }}
                                </h3>

                                <p class="mt-2 text-sm text-gray-500">
                                    {{ $produit->description }}
                                </p>

                                <p class="mt-4 text-xl font-bold text-[#0B4F6C]">
                                    {{ number_format((float) $produit->prix, 0, ',', ' ') }} FCFA
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    Stock disponible : {{ $produit->stock }}
                                </p>

                                <span class="mt-3 inline-block rounded bg-gray-100 px-2 py-1 text-xs text-gray-600">
                                    Sans ordonnance
                                </span>

                                <form action="{{ route('boutique.panier.ajouter') }}"
                                      method="POST"
                                      class="mt-5">
                                    @csrf

                                    <input type="hidden" name="produit_id"
                                           value="{{ $produit->id }}">

                                    <label class="mb-2 block text-sm font-medium text-gray-700">
                                        Quantité
                                    </label>

                                    <input type="number"
                                           name="quantite"
                                           value="1"
                                           min="1"
                                           max="{{ min(20, $produit->stock) }}"
                                           required
                                           class="mb-3 w-full rounded-lg border-gray-300">

                                    <button type="submit"
                                            class="w-full rounded-lg bg-[#0B4F6C] px-4 py-3 font-semibold text-white hover:bg-[#083d53]">
                                        Ajouter au panier
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>