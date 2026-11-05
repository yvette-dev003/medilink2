<x-app-layout>
    <div class="min-h-screen bg-[#F7F5F0] py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-[#2A3B47]">
                        Mon panier
                    </h1>
                    <p class="mt-2 text-gray-500">
                        Vérifiez votre commande avant de la confirmer.
                    </p>
                </div>

                <a href="{{ route('boutique.index') }}"
                   class="rounded-lg bg-[#0B4F6C] px-5 py-3 font-semibold text-white">
                    Continuer mes achats
                </a>
            </div>

            @if(session('success'))
                <div class="mb-6 rounded-lg bg-green-50 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-lg bg-red-50 p-4 text-red-700">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if($articles->isEmpty())
                <div class="rounded-xl bg-white p-10 text-center shadow-sm">
                    <p class="text-xl font-semibold text-[#2A3B47]">
                        Votre panier est vide.
                    </p>

                    <a href="{{ route('boutique.index') }}"
                       class="mt-5 inline-block rounded-lg bg-[#159A8A] px-5 py-3 font-semibold text-white">
                        Découvrir les produits
                    </a>
                </div>
            @else

                <div class="space-y-4">
                    @foreach($articles as $article)
                        <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl bg-white p-5 shadow-sm">

                            <div>
                                <h2 class="font-bold text-[#2A3B47]">
                                    {{ $article['produit']->nom }}
                                </h2>

                                <p class="mt-1 text-sm text-gray-500">
                                    Prix unitaire :
                                    {{ number_format((float) $article['produit']->prix, 0, ',', ' ') }} FCFA
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    Quantité : {{ $article['quantite'] }}
                                </p>

                                <p class="mt-2 font-bold text-[#0B4F6C]">
                                    {{ number_format($article['sous_total'], 0, ',', ' ') }} FCFA
                                </p>
                            </div>

                            <form method="POST"
                                  action="{{ route('boutique.panier.retirer', $article['produit']->id) }}">
                                @csrf

                                <button type="submit"
                                        class="rounded-lg bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-100">
                                    Retirer
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 rounded-xl bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-semibold text-[#2A3B47]">
                            Total de la commande
                        </span>

                        <span class="text-2xl font-bold text-[#0B4F6C]">
                            {{ number_format($total, 0, ',', ' ') }} FCFA
                        </span>
                    </div>
                </div>

                <div class="mt-8 rounded-xl bg-white p-6 shadow-sm">
                    <h2 class="mb-6 text-xl font-bold text-[#2A3B47]">
                        Finaliser ma commande
                    </h2>

                    <form method="POST" action="{{ route('boutique.commander') }}">
                        @csrf

                        <div class="grid gap-5 md:grid-cols-2">

                            <div>
                                <label class="mb-2 block font-medium text-gray-700">
                                    Téléphone de contact
                                </label>

                                <input type="text"
                                       name="telephone_contact"
                                       value="{{ old('telephone_contact', auth()->user()->telephone ?? '') }}"
                                       required
                                       class="w-full rounded-lg border-gray-300">
                            </div>

                            <div>
                                <label class="mb-2 block font-medium text-gray-700">
                                    Mode de retrait
                                </label>

                                <select name="mode_retrait"
                                        id="mode_retrait"
                                        required
                                        class="w-full rounded-lg border-gray-300">
                                    <option value="retrait">Retrait à la pharmacie</option>
                                    <option value="livraison">Livraison</option>
                                </select>
                            </div>

                            <div id="adresse_container" class="md:col-span-2 hidden">
                                <label class="mb-2 block font-medium text-gray-700">
                                    Adresse de livraison
                                </label>

                                <textarea name="adresse_livraison"
                                          rows="3"
                                          class="w-full rounded-lg border-gray-300">{{ old('adresse_livraison') }}</textarea>
                            </div>

                            <div class="md:col-span-2">
                                <label class="mb-2 block font-medium text-gray-700">
                                    Moyen de paiement souhaité
                                </label>

                                <select name="mode_paiement"
                                        required
                                        class="w-full rounded-lg border-gray-300">
                                    <option value="mtn_money">MTN Mobile Money</option>
                                    <option value="moov_money">Moov Money</option>
                                    <option value="carte">Carte bancaire</option>
                                </select>

                                <p class="mt-2 text-sm text-amber-700">
                                    Le paiement sera en attente jusqu'à sa confirmation.
                                    Cette interface ne déclenche pas encore de transaction réelle.
                                </p>
                            </div>

                            <div class="md:col-span-2">
                                <label class="mb-2 block font-medium text-gray-700">
                                    Notes complémentaires (facultatif)
                                </label>

                                <textarea name="notes"
                                          rows="3"
                                          class="w-full rounded-lg border-gray-300">{{ old('notes') }}</textarea>
                            </div>
                        </div>

                        <button type="submit"
                                class="mt-6 w-full rounded-lg bg-[#159A8A] px-6 py-4 font-bold text-white hover:bg-[#117c70]">
                            Confirmer ma commande
                        </button>
                    </form>
                </div>

            @endif

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mode = document.getElementById('mode_retrait');
            const adresse = document.getElementById('adresse_container');

            function afficherAdresse() {
                if (mode.value === 'livraison') {
                    adresse.classList.remove('hidden');
                } else {
                    adresse.classList.add('hidden');
                }
            }

            mode.addEventListener('change', afficherAdresse);
            afficherAdresse();
        });
    </script>
</x-app-layout>