<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-teal-700">
                    MediLink · Admissions
                </p>
                <h2 class="mt-1 text-xl font-semibold text-slate-800">
                    Dossiers patients
                </h2>
            </div>

            <a href="{{ route('espace.accueil') }}"
               class="text-sm font-semibold text-teal-700 hover:underline">
                ← Retour aux rendez-vous
            </a>
        </div>
    </x-slot>

    <main class="min-h-screen bg-[#F7F5F0] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-6xl">

            <section class="rounded-3xl bg-[#0B4F6C] p-7 text-white sm:p-9">
                <p class="text-sm font-bold uppercase tracking-widest text-teal-100">
                    Dossier patient numérique
                </p>
                <h1 class="mt-3 text-3xl font-bold">
                    Recherche et enregistrement
                </h1>
                <p class="mt-3 max-w-2xl leading-7 text-white/85">
                    Recherchez d’abord un dossier existant avant de créer
                    un nouveau dossier patient.
                </p>
            </section>

            @if (session('success'))
                <div class="mt-6 rounded-xl bg-green-50 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('warning'))
                <div class="mt-6 rounded-xl bg-amber-50 p-4 text-amber-900">
                    {{ session('warning') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-6 rounded-xl bg-red-50 p-4 text-red-700">
                    <p class="font-semibold">Vérifiez les informations saisies :</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($searchMessage)
                <div class="mt-6 rounded-xl bg-amber-50 p-4 text-amber-900">
                    {{ $searchMessage }}
                </div>
            @endif

            <section class="mt-8 rounded-2xl bg-white p-6 shadow-sm sm:p-8">
                <h2 class="text-xl font-bold text-slate-800">
                    1. Rechercher un dossier existant
                </h2>

                <form method="GET"
                      action="{{ route('accueil.dossiers') }}"
                      class="mt-5 space-y-5">

                    <div>
                        <label for="numero_dossier"
                               class="mb-2 block text-sm font-semibold text-slate-700">
                            Numéro du dossier
                        </label>

                        <input id="numero_dossier"
                               name="numero_dossier"
                               value="{{ $numero }}"
                               placeholder="Ex. ML-2026-AB12CD34"
                               class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                    </div>

                    <div class="text-center text-sm font-semibold uppercase text-slate-400">
                        Ou rechercher par identité
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="nom"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Nom complet
                            </label>

                            <input id="nom"
                                   name="nom"
                                   value="{{ $nom }}"
                                   placeholder="Nom et prénoms"
                                   class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                        </div>

                        <div>
                            <label for="telephone"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Téléphone
                            </label>

                            <input id="telephone"
                                   name="telephone"
                                   value="{{ $telephone }}"
                                   placeholder="Numéro de téléphone"
                                   class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                        </div>
                    </div>

                    <button type="submit"
                            class="rounded-xl bg-[#0B4F6C] px-5 py-3 font-semibold text-white hover:bg-[#083B51]">
                        Rechercher le dossier
                    </button>
                </form>
            </section>

            @if ($searched)
                <section class="mt-8 rounded-2xl bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-xl font-bold text-slate-800">
                        Résultats de la recherche
                    </h2>

                    @forelse ($dossiers as $dossier)
                        <article class="mt-5 rounded-xl border border-slate-200 p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-widest text-teal-700">
                                        Numéro de dossier
                                    </p>
                                    <p class="mt-1 text-lg font-bold text-slate-800">
                                        {{ $dossier->numero_dossier }}
                                    </p>
                                    <p class="mt-3 font-semibold text-slate-800">
                                        {{ $dossier->nom_complet }}
                                    </p>
                                    <p class="mt-1 text-sm text-slate-600">
                                        Téléphone : {{ $dossier->telephone }}
                                    </p>
                                    @if ($dossier->email)
                                        <p class="mt-1 text-sm text-slate-600">
                                            E-mail : {{ $dossier->email }}
                                        </p>
                                    @endif
                                    @if ($dossier->date_naissance)
                                        <p class="mt-1 text-sm text-slate-600">
                                            Date de naissance :
                                            {{ $dossier->date_naissance->format('d/m/Y') }}
                                        </p>
                                    @endif
                                </div>

                                <span class="rounded-full bg-green-50 px-3 py-2 text-sm font-semibold text-green-800">
                                    Dossier existant
                                </span>
                            </div>

                            @if ($dossier->antecedents_medicaux)
                                <div class="mt-5 rounded-xl bg-slate-50 p-4">
                                    <p class="font-semibold text-slate-700">
                                        Antécédents médicaux
                                    </p>
                                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $dossier->antecedents_medicaux }}</p>
                                </div>
                            @endif

                            @if ($dossier->allergies)
                                <div class="mt-3 rounded-xl bg-amber-50 p-4">
                                    <p class="font-semibold text-amber-900">
                                        Allergies signalées
                                    </p>
                                    <p class="mt-2 whitespace-pre-line text-sm text-amber-800">{{ $dossier->allergies }}</p>
                                </div>
                            @endif
                        </article>
                    @empty
                        <p class="mt-4 rounded-xl bg-slate-50 p-5 text-slate-600">
                            Aucun dossier correspondant. Vérifiez l’orthographe et le téléphone
                            avant d’envisager une création.
                        </p>
                    @endforelse
                </section>
            @endif

            <section class="mt-8 rounded-2xl bg-white p-6 shadow-sm sm:p-8">
                <h2 class="text-xl font-bold text-slate-800">
                    2. Enregistrer un nouveau dossier
                </h2>

                <p class="mt-2 text-sm leading-6 text-slate-600">
                    À utiliser uniquement après avoir vérifié qu’aucun dossier
                    correspondant n’existe.
                </p>

                <form method="POST"
                      action="{{ route('accueil.dossiers.store') }}"
                      class="mt-6 space-y-5">
                    @csrf

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="nom_complet"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Nom complet *
                            </label>
                            <input id="nom_complet"
                                   name="nom_complet"
                                   value="{{ old('nom_complet') }}"
                                   required
                                   maxlength="255"
                                   class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                        </div>

                        <div>
                            <label for="telephone_creation"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Téléphone *
                            </label>
                            <input id="telephone_creation"
                                   name="telephone"
                                   value="{{ old('telephone') }}"
                                   required
                                   maxlength="30"
                                   class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                        </div>

                        <div>
                            <label for="email_creation"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                E-mail
                            </label>
                            <input id="email_creation"
                                   name="email"
                                   type="email"
                                   value="{{ old('email') }}"
                                   class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                            <p class="mt-1 text-xs text-slate-500">
                                Pour relier le dossier à un compte Patient existant,
                                indiquez son e-mail et son nom exacts.
                            </p>
                        </div>

                        <div>
                            <label for="date_naissance"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Date de naissance
                            </label>
                            <input id="date_naissance"
                                   name="date_naissance"
                                   type="date"
                                   max="{{ now()->format('Y-m-d') }}"
                                   value="{{ old('date_naissance') }}"
                                   class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                        </div>

                        <div>
                            <label for="sexe"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Sexe
                            </label>
                            <select id="sexe"
                                    name="sexe"
                                    class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                                <option value="">Non précisé</option>
                                @foreach (['Femme', 'Homme', 'Autre', 'Non renseigné'] as $sexe)
                                    <option value="{{ $sexe }}"
                                        @selected(old('sexe') === $sexe)>
                                        {{ $sexe }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="adresse"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Adresse
                            </label>
                            <input id="adresse"
                                   name="adresse"
                                   value="{{ old('adresse') }}"
                                   class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="antecedents_medicaux"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Antécédents médicaux connus
                            </label>
                            <textarea id="antecedents_medicaux"
                                      name="antecedents_medicaux"
                                      rows="3"
                                      maxlength="5000"
                                      class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">{{ old('antecedents_medicaux') }}</textarea>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="allergies"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Allergies connues
                            </label>
                            <textarea id="allergies"
                                      name="allergies"
                                      rows="2"
                                      maxlength="3000"
                                      class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">{{ old('allergies') }}</textarea>
                        </div>
                    </div>

                    <div class="rounded-xl bg-amber-50 p-4 text-sm leading-6 text-amber-900">
                        Les informations médicales sont confidentielles.
                        Ne créez pas de doublon : recherchez d’abord le patient
                        avec son nom complet et son téléphone.
                    </div>

                    <button type="submit"
                            class="rounded-xl bg-teal-700 px-5 py-3 font-semibold text-white hover:bg-teal-800">
                        Créer le dossier patient
                    </button>
                </form>
            </section>

        </div>
    </main>
</x-app-layout>