<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-teal-700">
                    MediLink · Espace patient
                </p>
                <h2 class="mt-1 text-xl font-semibold text-slate-800">
                    Mon tableau de bord
                </h2>
            </div>

            <a href="{{ route('patient.rendez-vous') }}"
               class="rounded-xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white hover:bg-teal-800">
                + Prendre rendez-vous
            </a>
        </div>
    </x-slot>

    <main class="min-h-screen bg-[#F7F5F0] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">

            <section class="overflow-hidden rounded-3xl bg-[#0B4F6C] p-7 text-white shadow-sm sm:p-10">
                <p class="text-sm font-medium uppercase tracking-widest text-teal-100">
                    Votre santé, mieux accompagnée
                </p>

                <h1 class="mt-3 text-3xl font-bold sm:text-4xl">
                    {{ now()->hour < 12 ? 'Bonjour' : (now()->hour < 18 ? 'Bon après-midi' : 'Bonsoir') }},
                    {{ auth()->user()->name }} !
                </h1>

                <p class="mt-3 max-w-2xl leading-7 text-white/85">
                    Retrouvez vos rendez-vous et accédez progressivement à vos
                    services de santé depuis votre espace personnel MediLink.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('patient.rendez-vous') }}"
                    class="inline-flex rounded-xl bg-white px-5 py-3 font-semibold text-[#0B4F6C] hover:bg-teal-50">
                        Organiser une consultation
                    </a>

                    <a href="{{ route('patient.dossier') }}"
                    class="inline-flex rounded-xl border border-white/50 px-5 py-3 font-semibold text-white hover:bg-white/10">
                        Consulter mon dossier
                    </a>

                    <a href="{{ route('boutique.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#159A8A] px-6 py-3 font-semibold text-white shadow-md transition hover:bg-[#117c70]">
                        <span>🛍️</span>
                        Accéder à la boutique
                        <span>→</span>
                    </a>
                </div>

            </section>

            @if (isset($demandesAcces) && $demandesAcces->isNotEmpty())
            <section class="mt-7 rounded-2xl border border-amber-200 bg-white p-6 shadow-sm sm:p-8">
                <p class="text-xs font-bold uppercase tracking-widest text-amber-700">
                    Confidentialité du dossier
                </p>

                <h2 class="mt-2 text-xl font-bold text-slate-800">
                    Demandes d'accès en attente
                </h2>

                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Chaque professionnel demande individuellement l'autorisation
                    de consulter votre dossier.
                </p>

                @foreach ($demandesAcces as $demande)
                    <article class="mt-5 rounded-xl border border-slate-200 p-5">
                        <h3 class="font-bold text-slate-800">
                            {{ $demande->soignant->name }}
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Demande du {{ $demande->created_at->format('d/m/Y à H:i') }}
                        </p>

                        <div class="mt-4 rounded-lg bg-slate-50 p-4">
                            <p class="text-sm font-semibold text-slate-700">Motif</p>
                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $demande->motif }}</p>
                        </div>

                        <form method="POST"
                            action="{{ route('patient.acces.repondre', $demande) }}"
                            class="mt-5 flex flex-wrap gap-3">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    name="decision"
                                    value="accepte"
                                    class="rounded-xl bg-teal-700 px-5 py-3 font-semibold text-white hover:bg-teal-800">
                                Autoriser l'accès
                            </button>

                            <button type="submit"
                                    name="decision"
                                    value="refuse"
                                    class="rounded-xl border border-red-200 px-5 py-3 font-semibold text-red-700 hover:bg-red-50">
                                Refuser
                            </button>
                        </form>
                    </article>
                @endforeach
            </section>
            @endif

            <section class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Mes demandes et rendez-vous</p>
                    <p class="mt-3 text-3xl font-bold text-slate-800">
                        {{ $totalRendezVous }}
                    </p>
                    <p class="mt-2 text-sm text-slate-500">
                        Nombre total enregistré
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Prochain rendez-vous</p>

                    @if ($prochainRendezVous)
                        <p class="mt-3 text-lg font-bold text-slate-800">
                            {{ $prochainRendezVous->date_rendez_vous->format('d/m/Y') }}
                        </p>
                        <p class="mt-1 text-sm text-slate-600">
                            {{ $prochainRendezVous->date_rendez_vous->format('H:i') }}
                        </p>
                        <p class="mt-2 text-sm text-teal-700">
                            {{ $prochainRendezVous->statut === 'a_valider'
                                ? 'En attente de validation'
                                : ucfirst(str_replace('_', ' ', $prochainRendezVous->statut)) }}
                        </p>
                    @else
                        <p class="mt-3 font-semibold text-slate-800">
                            Aucun rendez-vous à venir
                        </p>
                        <p class="mt-2 text-sm text-slate-500">
                            Vous pouvez envoyer une nouvelle demande.
                        </p>
                    @endif
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Accès rapide</p>

                    <a href="{{ route('patient.rendez-vous') }}"
                       class="mt-4 block font-semibold text-teal-700 hover:text-teal-900">
                        Consulter mes rendez-vous →
                    </a>

                    <p class="mt-3 text-sm leading-6 text-slate-500">
                        Le dossier patient numérique et les ordonnances seront
                        intégrés dans les prochaines étapes.
                    </p>
                </div>

            </section>

            <section class="mt-8 rounded-2xl border border-slate-100 bg-white p-6 shadow-sm sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold text-slate-800">
                            Mes dernières demandes
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Historique personnel de vos rendez-vous
                        </p>
                    </div>

                    <a href="{{ route('patient.rendez-vous') }}"
                       class="text-sm font-semibold text-teal-700 hover:underline">
                        Voir tout
                    </a>
                </div>

                @forelse ($historique as $rdv)
                    <div class="mt-5 flex flex-col justify-between gap-3 rounded-xl border border-slate-100 p-4 sm:flex-row sm:items-center">
                        <div>
                            <p class="font-semibold text-slate-800">
                                {{ $rdv->service_suggere }}
                            </p>
                            <p class="mt-1 text-sm text-slate-500">
                                {{ $rdv->date_rendez_vous->format('d/m/Y à H:i') }}
                            </p>
                        </div>

                        <span class="w-fit rounded-full bg-amber-50 px-3 py-1 text-sm font-medium text-amber-800">
                            {{ ucfirst(str_replace('_', ' ', $rdv->statut)) }}
                        </span>
                    </div>
                @empty
                    <div class="mt-6 rounded-xl bg-slate-50 p-6 text-center">
                        <p class="font-medium text-slate-700">
                            Aucun rendez-vous enregistré pour le moment.
                        </p>
                        <a href="{{ route('patient.rendez-vous') }}"
                           class="mt-3 inline-block font-semibold text-teal-700 hover:underline">
                            Faire ma première demande
                        </a>
                    </div>
                @endforelse
            </section>

        </div>
    </main>
</x-app-layout>