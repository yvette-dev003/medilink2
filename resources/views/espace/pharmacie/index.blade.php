
<x-app-layout>

    {{-- EN-TÊTE --}}
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-[#159A8A]">
                MediLink · Pharmacie hospitalière
            </p>

            <h2 class="mt-1 text-xl font-semibold text-[#2A3B47]">
                Gestion de la pharmacie
            </h2>
        </div>
    </x-slot>

    <main class="min-h-screen bg-[#F7F5F0] px-4 py-8 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-7xl space-y-8">

            {{-- PRÉSENTATION --}}
            <section class="rounded-3xl bg-[#0B4F6C] p-7 text-white sm:p-9">

                <p class="text-sm font-bold uppercase tracking-widest text-teal-100">
                    Espace professionnel
                </p>

                <h1 class="mt-3 text-3xl font-bold">
                    {{ now()->hour < 12 ? 'Bonjour' : (now()->hour < 18 ? 'Bon après-midi' : 'Bonsoir') }},
                    {{ auth()->user()->name }} !
                </h1>

                <p class="mt-3 max-w-2xl leading-7 text-white/85">
                    Gérez les médicaments, surveillez les stocks, enregistrez
                    les réceptions et assurez le suivi des ordonnances
                    de la pharmacie hospitalière.
                </p>

                <a href="{{ route('pharmacie.boutique.index') }}"
                class="mt-6 inline-flex items-center gap-3 rounded-lg bg-[#159A8A] px-6 py-3 font-semibold text-white shadow-md transition hover:bg-[#117c70]">

                    <span class="text-xl">🛍️</span>

                    Accéder à la boutique

                    <span>→</span>
                </a>

            </section>


            {{-- MESSAGES DE CONFIRMATION --}}
            @if (session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">
                    <p class="font-semibold">
                        {{ session('success') }}
                    </p>
                </div>
            @endif


            {{-- MESSAGES D'ERREUR --}}
            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-5 text-[#C65B4E]">

                    <p class="font-semibold">
                        Vérifie les informations saisies :
                    </p>

                    <ul class="mt-2 list-inside list-disc text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif


            {{-- INDICATEURS --}}
            <section class="grid gap-5 sm:grid-cols-2">

                {{-- STOCK BAS --}}
                <article class="rounded-2xl border border-[#E2DED3] bg-white p-6">

                    <div class="flex items-center justify-between gap-3">

                        <div>
                            <p class="text-sm text-[#2A3B47]/70">
                                Produits sous le seuil de stock
                            </p>

                            <p class="mt-3 text-4xl font-bold text-[#D68A3C]">
                                {{ $stocksBas }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-[#D68A3C]/10 p-4 text-[#D68A3C]">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-8 w-8"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 9v4m0 4h.01M10.3 3.8 2.6 17.2A2 2 0 0 0 4.3 20h15.4a2 2 0 0 0 1.7-2.8L13.7 3.8a2 2 0 0 0-3.4 0Z"/>
                            </svg>
                        </div>

                    </div>

                    <p class="mt-3 text-sm text-[#2A3B47]/60">
                        Produits dont la quantité est inférieure
                        au seuil d'alerte.
                    </p>

                </article>


                {{-- PÉREMPTION --}}
                <article class="rounded-2xl border border-[#E2DED3] bg-white p-6">

                    <div class="flex items-center justify-between gap-3">

                        <div>
                            <p class="text-sm text-[#2A3B47]/70">
                                Lots expirés ou proches de la péremption
                            </p>

                            <p class="mt-3 text-4xl font-bold text-[#C65B4E]">
                                {{ $peremptionProche }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-[#C65B4E]/10 p-4 text-[#C65B4E]">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-8 w-8"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                            </svg>
                        </div>

                    </div>

                    <p class="mt-3 text-sm text-[#2A3B47]/60">
                        Lots encore en stock dont la date de péremption
                        est proche ou dépassée.
                    </p>

                </article>

            </section>


            {{-- VÉRIFICATION D'ORDONNANCE --}}
            <section class="rounded-2xl border border-[#E2DED3] bg-white p-6 shadow-sm sm:p-8">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-[#159A8A]">
                            Circuit des ordonnances
                        </p>

                        <h2 class="mt-2 text-xl font-bold text-[#2A3B47]">
                            Vérifier un code d'ordonnance
                        </h2>

                        <p class="mt-2 max-w-2xl text-sm leading-6 text-[#2A3B47]/70">
                            Saisis le code unique présenté par le patient
                            pour consulter les médicaments prescrits et
                            enregistrer leur délivrance.
                        </p>
                    </div>

                </div>

                <form method="GET"
                      action="{{ route('pharmacie.ordonnance.verifier') }}"
                      class="mt-6 flex flex-col gap-3 sm:flex-row">

                    <input
                        type="text"
                        name="code"
                        value="{{ request('code') }}"
                        required
                        autocomplete="off"
                        placeholder="Saisir le code unique de l'ordonnance"
                        class="w-full flex-1 rounded-xl border-[#E2DED3] px-4 py-3 focus:border-[#159A8A] focus:ring-[#159A8A]"
                    >

                    <button type="submit"
                            class="rounded-xl bg-[#0B4F6C] px-6 py-3 font-semibold text-white hover:bg-[#083E55]">
                        Vérifier le code
                    </button>

                </form>

            </section>


            {{-- ENTRÉE DE STOCK --}}
            <section class="rounded-2xl border border-[#E2DED3] bg-white p-6 shadow-sm sm:p-8">

                <div>

                    <p class="text-xs font-bold uppercase tracking-wider text-[#159A8A]">
                        Approvisionnement
                    </p>

                    <h2 class="mt-2 text-xl font-bold text-[#2A3B47]">
                        Enregistrer une entrée de stock
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-[#2A3B47]/70">
                        Enregistre l'arrivée d'un lot de médicaments.
                        Si le même médicament possède déjà ce numéro de lot
                        et cette date de péremption, sa quantité restante
                        sera actualisée selon la gestion prévue par le contrôleur.
                    </p>

                </div>


                <form method="POST"
                      action="{{ route('pharmacie.stock.store') }}"
                      class="mt-7 space-y-5">

                    @csrf

                    {{-- MÉDICAMENT --}}
                    <div>

                        <label for="medicament_id"
                               class="mb-2 block text-sm font-semibold text-[#2A3B47]">
                            Médicament *
                        </label>

                        <select
                            id="medicament_id"
                            name="medicament_id"
                            required
                            class="w-full rounded-xl border-[#E2DED3] px-4 py-3 focus:border-[#159A8A] focus:ring-[#159A8A]">

                            <option value="">
                                Choisir un médicament
                            </option>

                            @foreach ($medicaments as $medicament)

                                <option
                                    value="{{ $medicament->id }}"
                                    @selected(old('medicament_id') == $medicament->id)
                                >
                                    {{ $medicament->nom }}
                                    — {{ $medicament->forme }}
                                    {{ $medicament->dosage }}
                                    (stock :
                                    {{ (int) ($medicament->stock_total ?? 0) }}
                                    {{ $medicament->unite }})
                                </option>

                            @endforeach

                        </select>

                        @if ($medicaments->isEmpty())

                            <p class="mt-2 text-sm text-[#D68A3C]">
                                Aucun médicament actif n'est disponible
                                dans le catalogue.
                            </p>

                        @endif

                        @error('medicament_id')
                            <p class="mt-1 text-sm text-[#C65B4E]">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- NUMÉRO DE LOT ET PÉREMPTION --}}
                    <div class="grid gap-5 sm:grid-cols-2">

                        <div>

                            <label for="numero_lot"
                                   class="mb-2 block text-sm font-semibold text-[#2A3B47]">
                                Numéro de lot *
                            </label>

                            <input
                                id="numero_lot"
                                name="numero_lot"
                                type="text"
                                value="{{ old('numero_lot') }}"
                                maxlength="100"
                                required
                                placeholder="Ex. : LOT-2026-001"
                                class="w-full rounded-xl border-[#E2DED3] px-4 py-3 focus:border-[#159A8A] focus:ring-[#159A8A]"
                            >

                            @error('numero_lot')
                                <p class="mt-1 text-sm text-[#C65B4E]">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        <div>

                            <label for="date_peremption"
                                   class="mb-2 block text-sm font-semibold text-[#2A3B47]">
                                Date de péremption *
                            </label>

                            <input
                                id="date_peremption"
                                name="date_peremption"
                                type="date"
                                min="{{ today()->addDay()->format('Y-m-d') }}"
                                value="{{ old('date_peremption') }}"
                                required
                                class="w-full rounded-xl border-[#E2DED3] px-4 py-3 focus:border-[#159A8A] focus:ring-[#159A8A]"
                            >

                            @error('date_peremption')
                                <p class="mt-1 text-sm text-[#C65B4E]">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        {{-- QUANTITÉ --}}
                        <div>

                            <label for="quantite"
                                   class="mb-2 block text-sm font-semibold text-[#2A3B47]">
                                Quantité reçue *
                            </label>

                            <input
                                id="quantite"
                                name="quantite"
                                type="number"
                                min="1"
                                max="100000"
                                value="{{ old('quantite') }}"
                                required
                                placeholder="Ex. : 100"
                                class="w-full rounded-xl border-[#E2DED3] px-4 py-3 focus:border-[#159A8A] focus:ring-[#159A8A]"
                            >

                            @error('quantite')
                                <p class="mt-1 text-sm text-[#C65B4E]">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        {{-- PRIX --}}
                        <div>

                            <label for="prix_achat"
                                   class="mb-2 block text-sm font-semibold text-[#2A3B47]">
                                Prix d'achat unitaire (facultatif)
                            </label>

                            <input
                                id="prix_achat"
                                name="prix_achat"
                                type="number"
                                min="0"
                                max="999999999"
                                step="0.01"
                                value="{{ old('prix_achat') }}"
                                placeholder="Ex. : 50"
                                class="w-full rounded-xl border-[#E2DED3] px-4 py-3 focus:border-[#159A8A] focus:ring-[#159A8A]"
                            >

                            @error('prix_achat')
                                <p class="mt-1 text-sm text-[#C65B4E]">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>


                    {{-- COMMENTAIRE --}}
                    <div>

                        <label for="motif"
                               class="mb-2 block text-sm font-semibold text-[#2A3B47]">
                            Commentaire de réception
                        </label>

                        <input
                            id="motif"
                            name="motif"
                            type="text"
                            maxlength="255"
                            value="{{ old('motif') }}"
                            placeholder="Ex. : réception d'une livraison"
                            class="w-full rounded-xl border-[#E2DED3] px-4 py-3 focus:border-[#159A8A] focus:ring-[#159A8A]"
                        >

                        @error('motif')
                            <p class="mt-1 text-sm text-[#C65B4E]">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- VALIDATION --}}
                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-[#E2DED3] pt-5">


<button
    type="submit"
    @disabled($medicaments->isEmpty())
    class="inline-flex w-full items-center justify-center gap-3 rounded-xl bg-[#0B4F6C] px-7 py-3.5 text-sm font-semibold tracking-wide text-white shadow-sm transition duration-200 hover:bg-[#083E55] hover:shadow-md focus:outline-none focus:ring-4 focus:ring-[#0B4F6C]/20 active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto">

    <svg xmlns="http://www.w3.org/2000/svg"
         class="h-5 w-5"
         fill="none"
         viewBox="0 0 24 24"
         stroke="currentColor"
         stroke-width="2">
        <path stroke-linecap="round"
              stroke-linejoin="round"
              d="M12 4v16m8-8H4"/>
    </svg>

    Enregistrer la réception

</button>


                    </div>

                </form>

            </section>


            {{-- ÉTAT GLOBAL DU STOCK --}}
            <section class="overflow-hidden rounded-2xl border border-[#E2DED3] bg-white shadow-sm">

                <div class="border-b border-[#E2DED3] p-6">

                    <p class="text-xs font-bold uppercase tracking-wider text-[#159A8A]">
                        Inventaire
                    </p>

                    <h2 class="mt-2 text-xl font-bold text-[#2A3B47]">
                        État du stock des médicaments
                    </h2>

                    <p class="mt-2 text-sm text-[#2A3B47]/70">
                        Quantités enregistrées et seuils d'alerte par produit.
                    </p>

                </div>


                <div class="overflow-x-auto">

                    <table class="w-full min-w-[750px] text-left text-sm">

                        <thead class="bg-[#0B4F6C] text-white">

                            <tr>
                                <th class="p-4">Produit</th>
                                <th class="p-4">Forme</th>
                                <th class="p-4">Dosage</th>
                                <th class="p-4">Stock actuel</th>
                                <th class="p-4">Seuil d'alerte</th>
                                <th class="p-4">Statut</th>
                            </tr>

                        </thead>


                        <tbody class="divide-y divide-[#E2DED3]">

                            @forelse ($medicaments as $medicament)

                                @php
                                    $stockActuel = (int) ($medicament->stock_total ?? 0);
                                    $seuil = (int) ($medicament->seuil_alerte ?? 0);
                                    $stockBas = $stockActuel < $seuil;
                                @endphp

                                <tr class="hover:bg-[#F7F5F0]">

                                    <td class="p-4 font-semibold text-[#2A3B47]">
                                        {{ $medicament->nom }}
                                    </td>

                                    <td class="p-4 text-[#2A3B47]/75">
                                        {{ $medicament->forme ?? '-' }}
                                    </td>

                                    <td class="p-4 text-[#2A3B47]/75">
                                        {{ $medicament->dosage ?? '-' }}
                                    </td>

                                    <td class="p-4 font-semibold text-[#2A3B47]">
                                        {{ $stockActuel }}
                                        {{ $medicament->unite ?? 'unités' }}
                                    </td>

                                    <td class="p-4">
                                        {{ $seuil }}
                                    </td>

                                    <td class="p-4">

                                        @if ($stockBas)

                                            <span class="inline-flex rounded-full bg-[#D68A3C]/15 px-3 py-1 text-xs font-semibold text-[#9B5B12]">
                                                Stock bas
                                            </span>

                                        @else

                                            <span class="inline-flex rounded-full bg-[#159A8A]/15 px-3 py-1 text-xs font-semibold text-[#117C70]">
                                                Disponible
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6"
                                        class="p-6 text-center text-[#2A3B47]/60">
                                        Aucun médicament enregistré.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>


            {{-- LOTS : PRIORITÉ FEFO --}}
            <section class="overflow-hidden rounded-2xl border border-[#E2DED3] bg-white shadow-sm">

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#E2DED3] p-6">

                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-[#159A8A]">
                            Gestion des péremptions
                        </p>

                        <h2 class="mt-2 text-xl font-bold text-[#2A3B47]">
                            Lots en stock — ordre FEFO
                        </h2>
                    </div>

                    <span class="rounded-full bg-[#159A8A]/10 px-4 py-2 text-sm font-semibold text-[#117C70]">
                        Péremption la plus proche en premier
                    </span>

                </div>


                <div class="overflow-x-auto">

                    <table class="w-full min-w-[750px] text-left text-sm">

                        <thead class="bg-[#0B4F6C] text-white">

                            <tr>
                                <th class="p-4">Médicament</th>
                                <th class="p-4">Numéro de lot</th>
                                <th class="p-4">Quantité restante</th>
                                <th class="p-4">Date de péremption</th>
                                <th class="p-4">Statut</th>
                            </tr>

                        </thead>


                        <tbody class="divide-y divide-[#E2DED3]">

                            @forelse ($lots as $lot)

                                <tr class="hover:bg-[#F7F5F0]">

                                    <td class="p-4 font-semibold text-[#2A3B47]">
                                        {{ $lot->medicament->nom }}
                                    </td>

                                    <td class="p-4 text-[#2A3B47]/75">
                                        {{ $lot->numero_lot }}
                                    </td>

                                    <td class="p-4 font-semibold text-[#2A3B47]">
                                        {{ $lot->quantite_restante }}
                                        {{ $lot->medicament->unite }}
                                    </td>

                                    <td class="p-4 text-[#2A3B47]/75">
                                        {{ $lot->date_peremption->format('d/m/Y') }}
                                    </td>

                                    <td class="p-4">

                                        @if ($lot->date_peremption->lt(today()))

                                            <span class="inline-flex rounded-full bg-[#C65B4E]/15 px-3 py-1 text-xs font-semibold text-[#C65B4E]">
                                                Expiré
                                            </span>

                                        @elseif ($lot->date_peremption->lte(today()->addDays(30)))

                                            <span class="inline-flex rounded-full bg-[#D68A3C]/15 px-3 py-1 text-xs font-semibold text-[#9B5B12]">
                                                Péremption proche
                                            </span>

                                        @else

                                            <span class="inline-flex rounded-full bg-[#159A8A]/15 px-3 py-1 text-xs font-semibold text-[#117C70]">
                                                Disponible
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5"
                                        class="p-6 text-center text-[#2A3B47]/60">
                                        Aucun lot n'a encore été enregistré.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>


            {{-- HISTORIQUE DES MOUVEMENTS --}}
            <section class="overflow-hidden rounded-2xl border border-[#E2DED3] bg-white shadow-sm">

                <div class="border-b border-[#E2DED3] p-6">

                    <p class="text-xs font-bold uppercase tracking-wider text-[#159A8A]">
                        Traçabilité
                    </p>

                    <h2 class="mt-2 text-xl font-bold text-[#2A3B47]">
                        Derniers mouvements de stock
                    </h2>

                    <p class="mt-2 text-sm text-[#2A3B47]/70">
                        Historique des dernières entrées et sorties de stock.
                    </p>

                </div>


                <div class="overflow-x-auto">

                    <table class="w-full min-w-[700px] text-left text-sm">

                        <thead class="bg-[#0B4F6C] text-white">

                            <tr>
                                <th class="p-4">Date</th>
                                <th class="p-4">Type d'opération</th>
                                <th class="p-4">Quantité</th>
                                <th class="p-4">Avant</th>
                                <th class="p-4">Après</th>
                                <th class="p-4">Motif</th>
                            </tr>

                        </thead>


                        <tbody class="divide-y divide-[#E2DED3]">

                            @forelse ($mouvements as $mouvement)

                                <tr class="hover:bg-[#F7F5F0]">

                                    <td class="p-4 text-[#2A3B47]/75">
                                        {{ $mouvement->created_at?->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="p-4">

                                        @if ($mouvement->type === 'entree')

                                            <span class="font-semibold text-[#159A8A]">
                                                Entrée
                                            </span>

                                        @elseif ($mouvement->type === 'sortie_ordonnance')

                                            <span class="font-semibold text-[#C65B4E]">
                                                Sortie — Ordonnance
                                            </span>

                                        @else

                                            <span class="font-semibold text-[#2A3B47]">
                                                {{ str_replace('_', ' ', ucfirst($mouvement->type)) }}
                                            </span>

                                        @endif

                                    </td>

                                    <td class="p-4 font-semibold">
                                        {{ $mouvement->quantite }}
                                    </td>

                                    <td class="p-4">
                                        {{ $mouvement->quantite_avant }}
                                    </td>

                                    <td class="p-4">
                                        {{ $mouvement->quantite_apres }}
                                    </td>

                                    <td class="p-4 text-[#2A3B47]/75">
                                        {{ $mouvement->motif ?? '-' }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6"
                                        class="p-6 text-center text-[#2A3B47]/60">
                                        Aucun mouvement de stock enregistré.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>


            {{-- RAPPEL DU FONCTIONNEMENT --}}
            <section class="rounded-2xl border border-[#E2DED3] bg-white p-6">

                <h2 class="text-lg font-bold text-[#2A3B47]">
                    Règles de gestion du stock
                </h2>

                <div class="mt-4 grid gap-4 sm:grid-cols-3">

                    <div>
                        <p class="font-semibold text-[#0B4F6C]">
                            Entrée de stock
                        </p>
                        <p class="mt-1 text-sm leading-6 text-[#2A3B47]/70">
                            Chaque réception est enregistrée avec son
                            numéro de lot et sa date de péremption.
                        </p>
                    </div>

                    <div>
                        <p class="font-semibold text-[#0B4F6C]">
                            Sortie de stock
                        </p>
                        <p class="mt-1 text-sm leading-6 text-[#2A3B47]/70">
                            Le stock est décrémenté lors des ventes
                            ou des délivrances enregistrées.
                        </p>
                    </div>

                    <div>
                        <p class="font-semibold text-[#0B4F6C]">
                            Règle FEFO
                        </p>
                        <p class="mt-1 text-sm leading-6 text-[#2A3B47]/70">
                            Les lots dont la date de péremption
                            est la plus proche sont proposés en priorité.
                        </p>
                    </div>

                </div>

            </section>


            {{-- PIED DE PAGE --}}
            <footer class="pb-4 text-center text-xs text-[#2A3B47]/50">
                MediLink · Gestion intégrée de la pharmacie hospitalière
            </footer>

        </div>

    </main>

</x-app-layout>
