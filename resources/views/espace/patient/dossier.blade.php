<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-teal-700">
                    MediLink · Espace patient
                </p>
                <h2 class="mt-1 text-xl font-semibold text-slate-800">
                    Mon dossier médical
                </h2>
            </div>

            <a href="{{ route('espace.patient') }}"
               class="text-sm font-semibold text-teal-700 hover:underline">
                ← Retour à l'accueil
            </a>
        </div>
    </x-slot>

    <main class="min-h-screen bg-[#F7F5F0] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl">

            <section class="rounded-3xl bg-[#0B4F6C] p-7 text-white sm:p-9">
                <p class="text-sm font-bold uppercase tracking-widest text-teal-100">
                    Informations personnelles
                </p>

                <h1 class="mt-3 text-3xl font-bold">
                    Mon dossier patient numérique
                </h1>

                <p class="mt-3 leading-7 text-white/85">
                    Retrouvez vos informations administratives et les
                    informations médicales qui vous sont destinées.
                </p>
            </section>

            @if ($dossier)
                <section class="mt-7 rounded-2xl border border-slate-100 bg-white p-6 shadow-sm sm:p-8">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="text-sm text-slate-500">
                                Numéro de dossier patient
                            </p>

                            <p class="mt-2 text-2xl font-bold text-teal-800">
                                {{ $dossier->numero_dossier }}
                            </p>
                        </div>

                        <span class="rounded-full bg-green-50 px-4 py-2 text-sm font-semibold text-green-800">
                            Dossier retrouvé
                        </span>
                    </div>

                    <div class="mt-7 grid gap-5 sm:grid-cols-2">
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-sm text-slate-500">Nom complet</p>
                            <p class="mt-2 font-semibold text-slate-800">
                                {{ $dossier->nom_complet }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-sm text-slate-500">Téléphone</p>
                            <p class="mt-2 font-semibold text-slate-800">
                                {{ $dossier->telephone }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-sm text-slate-500">Adresse e-mail</p>
                            <p class="mt-2 break-words font-semibold text-slate-800">
                                {{ $dossier->email ?: 'Non renseignée' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-sm text-slate-500">Date de naissance</p>
                            <p class="mt-2 font-semibold text-slate-800">
                                {{ $dossier->date_naissance?->format('d/m/Y') ?? 'Non renseignée' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-sm text-slate-500">Sexe</p>
                            <p class="mt-2 font-semibold text-slate-800">
                                {{ $dossier->sexe ?: 'Non renseigné' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-sm text-slate-500">Adresse</p>
                            <p class="mt-2 font-semibold text-slate-800">
                                {{ $dossier->adresse ?: 'Non renseignée' }}
                            </p>
                        </div>
                    </div>
                </section>

                <section class="mt-6 grid gap-5 sm:grid-cols-2">
                    <article class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl">🩺</span>
                            <h2 class="text-lg font-bold text-slate-800">
                                Antécédents médicaux
                            </h2>
                        </div>

                        <p class="mt-4 whitespace-pre-line leading-7 text-slate-600">
                            {{ $dossier->antecedents_medicaux ?: 'Aucun antécédent enregistré pour le moment.' }}
                        </p>
                    </article>

                    <article class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl">⚕️</span>
                            <h2 class="text-lg font-bold text-slate-800">
                                Allergies connues
                            </h2>
                        </div>

                        <p class="mt-4 whitespace-pre-line leading-7 text-slate-600">
                            {{ $dossier->allergies ?: 'Aucune allergie enregistrée pour le moment.' }}
                        </p>
                    </article>
                </section>

            @else
                <section class="mt-7 rounded-2xl border border-amber-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="flex items-start gap-4">
                        <span class="text-3xl">📋</span>

                        <div>
                            <h2 class="text-xl font-bold text-slate-800">
                                Votre dossier n'est pas encore relié à ce compte
                            </h2>

                            <p class="mt-3 leading-7 text-slate-600">
                                Cela ne signifie pas forcément que votre dossier
                                n'existe pas. L'accueil doit vérifier vos
                                informations et rattacher le bon dossier à
                                votre compte Patient.
                            </p>

                            <a href="{{ route('patient.rendez-vous') }}"
                               class="mt-5 inline-flex rounded-xl bg-[#0B4F6C] px-5 py-3 font-semibold text-white hover:bg-[#083B51]">
                                Consulter mes rendez-vous
                            </a>
                        </div>
                    </div>
                </section>
            @endif

            <section class="mt-7 rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-bold text-slate-800">
                    Historique médical et ordonnances
                </h2>

                <p class="mt-3 leading-7 text-slate-600">
                    L'historique des consultations, les résultats d'examens
                    et les ordonnances numériques seront affichés ici une fois
                    leurs modules connectés à ce dossier.
                </p>

                <p class="mt-3 text-sm text-slate-500">
                    Les notes internes du personnel soignant ne font pas partie
                    des informations accessibles au patient.
                </p>
            </section>

        </div>
    </main>
</x-app-layout>