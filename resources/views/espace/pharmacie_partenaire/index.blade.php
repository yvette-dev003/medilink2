
<x-app-layout>

    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-[#159A8A]">
                MediLink · Pharmacie partenaire
            </p>

            <h2 class="mt-1 text-xl font-semibold text-[#2A3B47]">
                Portail de délivrance des ordonnances
            </h2>
        </div>
    </x-slot>

    <main class="min-h-screen bg-[#F7F5F0] px-4 py-8 sm:px-6">

        <div class="mx-auto max-w-4xl space-y-6">

            <section class="rounded-3xl bg-[#0B4F6C] p-7 text-white sm:p-9">

                <p class="text-sm font-bold uppercase tracking-widest text-teal-100">
                    Espace pharmacie externe
                </p>

                <h1 class="mt-3 text-3xl font-bold">
                    Bienvenue, {{ auth()->user()->name }} !
                </h1>

                <p class="mt-3 max-w-2xl leading-7 text-white/85">
                    Vérifiez les ordonnances émises par l'hôpital et
                    enregistrez les médicaments que votre pharmacie
                    peut délivrer au patient.
                </p>

            </section>


            @if (session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif


            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-5 text-[#C65B4E]">

                    <p class="font-semibold">
                        Vérifie les informations :
                    </p>

                    <ul class="mt-2 list-inside list-disc text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif


            {{-- PREMIÈRE INSCRIPTION --}}
            @if (!$profil)

                <section class="rounded-2xl border border-[#E2DED3] bg-white p-6 shadow-sm sm:p-8">

                    <p class="text-xs font-bold uppercase tracking-wider text-[#159A8A]">
                        Inscription unique
                    </p>

                    <h2 class="mt-2 text-xl font-bold text-[#2A3B47]">
                        Enregistrer votre pharmacie
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-[#2A3B47]/70">
                        Renseignez les informations officielles de votre
                        établissement. Une validation administrative
                        est nécessaire avant l'accès aux ordonnances.
                    </p>

                    <form method="POST"
                          action="{{ route('partenaire.profil.store') }}"
                          class="mt-6 space-y-5">

                        @csrf

                        <div>
                            <label for="nom"
                                   class="mb-2 block text-sm font-semibold text-[#2A3B47]">
                                Nom de la pharmacie *
                            </label>

                            <input
                                id="nom"
                                name="nom"
                                type="text"
                                value="{{ old('nom') }}"
                                maxlength="150"
                                required
                                placeholder="Nom officiel de l'établissement"
                                class="w-full rounded-xl border-[#E2DED3] px-4 py-3 focus:border-[#159A8A] focus:ring-[#159A8A]"
                            >
                        </div>


                        <div>
                            <label for="localisation"
                                   class="mb-2 block text-sm font-semibold text-[#2A3B47]">
                                Localisation *
                            </label>

                            <input
                                id="localisation"
                                name="localisation"
                                type="text"
                                value="{{ old('localisation') }}"
                                maxlength="255"
                                required
                                placeholder="Ville, quartier, adresse"
                                class="w-full rounded-xl border-[#E2DED3] px-4 py-3 focus:border-[#159A8A] focus:ring-[#159A8A]"
                            >
                        </div>


                        <div>
                            <label for="numero_licence"
                                   class="mb-2 block text-sm font-semibold text-[#2A3B47]">
                                Numéro de licence officielle *
                            </label>

                            <input
                                id="numero_licence"
                                name="numero_licence"
                                type="text"
                                value="{{ old('numero_licence') }}"
                                maxlength="100"
                                required
                                placeholder="Numéro figurant sur la licence"
                                class="w-full rounded-xl border-[#E2DED3] px-4 py-3 focus:border-[#159A8A] focus:ring-[#159A8A]"
                            >
                        </div>


                        <button
                            type="submit"
                            class="w-full rounded-xl bg-[#0B4F6C] px-6 py-3.5 font-semibold text-white shadow-sm transition hover:bg-[#083E55] sm:w-auto">

                            Soumettre mon inscription

                        </button>

                    </form>

                </section>


            {{-- INSCRIPTION EN ATTENTE --}}
            @elseif ($profil->statut === 'en_attente')

                <section class="rounded-2xl border border-[#D68A3C]/30 bg-white p-7">

                    <span class="inline-flex rounded-full bg-[#D68A3C]/15 px-3 py-1 text-sm font-semibold text-[#9B5B12]">
                        Inscription en attente
                    </span>

                    <h2 class="mt-4 text-xl font-bold text-[#2A3B47]">
                        Votre pharmacie est enregistrée.
                    </h2>

                    <p class="mt-2 leading-7 text-[#2A3B47]/70">
                        Votre inscription doit être validée par
                        l'administration de MediLink avant que vous
                        puissiez rechercher et délivrer des ordonnances.
                    </p>

                    <div class="mt-5 rounded-xl bg-[#F7F5F0] p-4 text-sm text-[#2A3B47]">

                        <p>
                            <strong>Pharmacie :</strong>
                            {{ $profil->nom }}
                        </p>

                        <p class="mt-2">
                            <strong>Localisation :</strong>
                            {{ $profil->localisation }}
                        </p>

                        <p class="mt-2">
                            <strong>Licence :</strong>
                            {{ $profil->numero_licence }}
                        </p>

                    </div>

                </section>


            {{-- INSCRIPTION REFUSÉE --}}
            @elseif ($profil->statut === 'refusee')

                <section class="rounded-2xl border border-red-200 bg-white p-7">

                    <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-sm font-semibold text-[#C65B4E]">
                        Inscription refusée
                    </span>

                    <h2 class="mt-4 text-xl font-bold text-[#2A3B47]">
                        Votre inscription n'a pas été validée.
                    </h2>

                    <p class="mt-2 leading-7 text-[#2A3B47]/70">
                        Contactez l'administration de MediLink pour
                        connaître les motifs du refus et les démarches
                        à effectuer.
                    </p>

                </section>


            {{-- PORTAIL ACTIF --}}
            @else

                <section class="rounded-2xl border border-[#E2DED3] bg-white p-6 shadow-sm sm:p-8">

                    <div class="flex flex-wrap items-center justify-between gap-3">

                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-[#159A8A]">
                                Pharmacie validée
                            </p>

                            <h2 class="mt-2 text-xl font-bold text-[#2A3B47]">
                                Vérifier une ordonnance
                            </h2>
                        </div>

                        <span class="rounded-full bg-[#159A8A]/10 px-3 py-2 text-sm font-semibold text-[#117C70]">
                            Compte actif
                        </span>

                    </div>


                    <p class="mt-3 text-sm leading-6 text-[#2A3B47]/70">
                        Saisissez le code unique présenté par le patient.
                        Seules les informations nécessaires à la délivrance
                        seront affichées.
                    </p>


                    <form method="GET"
                          action="{{ route('partenaire.ordonnance.rechercher') }}"
                          class="mt-6 flex flex-col gap-3 sm:flex-row">

                        <input
                            type="text"
                            name="code"
                            value="{{ $code }}"
                            required
                            autocomplete="off"
                            placeholder="Saisir le code de l'ordonnance"
                            class="w-full flex-1 rounded-xl border-[#E2DED3] px-4 py-3 focus:border-[#159A8A] focus:ring-[#159A8A]"
                        >

                        <button
                            type="submit"
                            class="rounded-xl bg-[#0B4F6C] px-6 py-3 font-semibold text-white hover:bg-[#083E55]">

                            Rechercher

                        </button>

                    </form>

                </section>


                {{-- CODE INTROUVABLE --}}
                @if ($code !== '' && !$ordonnance)

                    <div class="rounded-xl border border-red-200 bg-red-50 p-5 text-[#C65B4E]">

                        <p class="font-semibold">
                            Ordonnance introuvable.
                        </p>

                        <p class="mt-1 text-sm">
                            Vérifiez le code présenté par le patient
                            et effectuez une nouvelle recherche.
                        </p>

                    </div>

                @endif


                {{-- RÉSULTAT DE LA RECHERCHE --}}
                @if ($ordonnance)

                    <section class="overflow-hidden rounded-2xl border border-[#E2DED3] bg-white shadow-sm">

                        <div class="border-b border-[#E2DED3] p-6">

                            <p class="text-xs font-bold uppercase tracking-wider text-[#159A8A]">
                                Ordonnance vérifiée
                            </p>

                            <h2 class="mt-2 text-xl font-bold text-[#2A3B47]">
                                Médicaments prescrits
                            </h2>

                            <p class="mt-2 text-sm text-[#2A3B47]/70">
                                Prescripteur :
                                <strong>
                                    {{ $prescripteur?->name ?? 'Non renseigné' }}
                                </strong>
                            </p>

                            <p class="mt-2 text-xs text-[#2A3B47]/50">
                                Les informations du dossier médical
                                du patient ne sont pas accessibles à cette pharmacie.
                            </p>

                        </div>


                        @if ($ordonnance->statut === 'entierement_delivree')

                            <div class="m-6 rounded-xl border border-green-200 bg-green-50 p-5 text-green-800">

                                <p class="font-bold">
                                    Ordonnance entièrement délivrée.
                                </p>

                                <p class="mt-1 text-sm">
                                    Tous les médicaments ont déjà été délivrés.
                                    Aucune nouvelle délivrance n'est autorisée.
                                </p>

                            </div>

                        @else

                            <form
                                method="POST"
                                action="{{ route('partenaire.ordonnance.delivrer', $ordonnance) }}">

                                @csrf

                                <input
                                    type="hidden"
                                    name="code"
                                    value="{{ $code }}"
                                >


                                <div class="overflow-x-auto">

                                    <table class="w-full min-w-[750px] text-left text-sm">

                                        <thead class="bg-[#0B4F6C] text-white">

                                            <tr>
                                                <th class="p-4">Médicament</th>
                                                <th class="p-4">Posologie</th>
                                                <th class="p-4">Prescrite</th>
                                                <th class="p-4">Déjà délivrée</th>
                                                <th class="p-4">Reste à délivrer</th>
                                                <th class="p-4">Quantité délivrée ici</th>
                                            </tr>

                                        </thead>


                                        <tbody class="divide-y divide-[#E2DED3]">

                                            @foreach ($ordonnance->medicaments as $medicament)

                                                @php
                                                    $prescrite = (int) $medicament->pivot->quantite_prescrite;

                                                    $dejaDelivree = (int) $medicament->pivot->quantite_delivree;

                                                    $reste = max(0, $prescrite - $dejaDelivree);
                                                @endphp

                                                <tr class="hover:bg-[#F7F5F0]">

                                                    <td class="p-4">

                                                        <p class="font-semibold text-[#2A3B47]">
                                                            {{ $medicament->nom }}
                                                        </p>

                                                        <p class="mt-1 text-xs text-[#2A3B47]/60">
                                                            {{ $medicament->forme }}
                                                            {{ $medicament->dosage }}
                                                        </p>

                                                    </td>


                                                    <td class="p-4 text-[#2A3B47]/75">
                                                        {{ $medicament->pivot->posologie ?? '-' }}
                                                    </td>


                                                    <td class="p-4">
                                                        {{ $prescrite }}
                                                    </td>


                                                    <td class="p-4">
                                                        {{ $dejaDelivree }}
                                                    </td>


                                                    <td class="p-4 font-semibold text-[#0B4F6C]">
                                                        {{ $reste }}
                                                    </td>


                                                    <td class="p-4">

                                                        <input
                                                            type="number"
                                                            name="quantites[{{ $medicament->id }}]"
                                                            min="0"
                                                            max="{{ $reste }}"
                                                            value="0"
                                                            @disabled($reste === 0)
                                                            class="w-28 rounded-lg border-[#E2DED3] px-3 py-2 focus:border-[#159A8A] focus:ring-[#159A8A]"
                                                        >

                                                    </td>

                                                </tr>

                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>


                                <div class="flex flex-col gap-3 border-t border-[#E2DED3] p-6 sm:flex-row sm:items-center sm:justify-between">

                                    <p class="text-xs leading-5 text-[#2A3B47]/60">
                                        Saisissez uniquement les quantités
                                        réellement remises au patient.
                                        Les quantités déjà délivrées ne
                                        peuvent pas être délivrées une seconde fois.
                                    </p>

                                    <button
                                        type="submit"
                                        class="shrink-0 rounded-xl bg-[#0B4F6C] px-6 py-3 font-semibold text-white hover:bg-[#083E55]">

                                        Confirmer la délivrance

                                    </button>

                                </div>

                            </form>

                        @endif

                    </section>

                @endif

            @endif


            <footer class="pb-4 text-center text-xs text-[#2A3B47]/50">
                MediLink · Portail sécurisé des pharmacies partenaires
            </footer>

        </div>

    </main>

</x-app-layout>
