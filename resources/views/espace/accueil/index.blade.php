<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-teal-700">
                    MediLink · Accueil
                </p>
                <h2 class="mt-1 text-xl font-semibold text-slate-800">
                    Gestion des rendez-vous
                </h2>
            </div>

            <span class="rounded-full bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-800">
                {{ $demandes->count() }} demande(s) à traiter
            </span>
        </div>
    </x-slot>

    <main class="min-h-screen bg-[#F7F5F0] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">

            <section class="rounded-3xl bg-[#0B4F6C] p-7 text-white sm:p-9">
                <p class="text-sm font-semibold uppercase tracking-widest text-teal-100">
                    Service des admissions
                </p>

                <h1 class="mt-3 text-3xl font-bold">
                    {{ now()->hour < 12 ? 'Bonjour' : (now()->hour < 18 ? 'Bon après-midi' : 'Bonsoir') }},
                    {{ auth()->user()->name }} !
                </h1>

                <p class="mt-3 max-w-2xl leading-7 text-white/85">
                    Consultez les demandes, vérifiez le service proposé et
                    confirmez l'orientation avant de valider le rendez-vous.
                </p>
            </section>

            @if (session('success'))
                <div class="mt-6 rounded-xl bg-green-50 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mt-6 rounded-xl bg-red-50 p-4 text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-6 rounded-xl bg-red-50 p-4 text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Actions rapides de l'accueil --}}
            <section class="mt-7 grid gap-5 sm:grid-cols-2">

                <a href="{{ route('accueil.dossiers') }}"
                class="group rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-teal-50 text-2xl">
                            📁
                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-slate-800">
                                Dossiers patients
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                Rechercher ou créer un dossier
                            </p>
                        </div>
                    </div>

                    <p class="mt-5 font-semibold text-teal-700">
                        Accéder aux dossiers →
                    </p>
                </a>

                <a href="#demandes-attente"
                class="group rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-amber-50 text-2xl">
                            📅
                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-slate-800">
                                Rendez-vous
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                Consulter les demandes en attente
                            </p>
                        </div>
                    </div>

                    <p class="mt-5 font-semibold text-amber-700">
                        Gérer les rendez-vous →
                    </p>
                </a>

            </section>
            <section id="demandes-attente" class="mt-8">
                <h2 class="text-2xl font-bold text-slate-800">
                    Demandes en attente
                </h2>

                <p class="mt-2 text-slate-600">
                    Les demandes confirmées ou refusées ne figurent plus dans cette liste.
                </p>

                @forelse ($demandes as $rdv)
                    <article class="mt-5 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm sm:p-7">

                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-teal-700">
                                    Demande nº {{ $rdv->id }}
                                </p>

                                <h3 class="mt-2 text-xl font-bold text-slate-800">
                                    {{ $rdv->user->name ?? 'Patient non identifié' }}
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    {{ $rdv->user->email ?? 'E-mail indisponible' }}
                                </p>
                            </div>

                            <span class="rounded-full bg-amber-50 px-3 py-2 text-sm font-semibold text-amber-800">
                                À valider
                            </span>
                        </div>

                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-xl bg-slate-50 p-4">
                                <p class="text-sm text-slate-500">
                                    Date souhaitée
                                </p>

                                <p class="mt-1 font-semibold text-slate-800">
                                    {{ $rdv->date_rendez_vous->format('d/m/Y à H:i') }}
                                </p>
                            </div>

                            <div class="rounded-xl bg-teal-50 p-4">
                                <p class="text-sm text-slate-600">
                                    Service suggéré
                                </p>

                                <p class="mt-1 font-semibold text-teal-900">
                                    {{ $rdv->service_suggere }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-5">
                            <p class="font-semibold text-slate-700">
                                Motif indiqué par le patient
                            </p>

                            <p class="mt-2 whitespace-pre-line leading-6 text-slate-600">{{ $rdv->motif }}</p>
                        </div>

                        <form method="POST"
                              action="{{ route('accueil.rendez-vous.valider', $rdv) }}"
                              class="mt-6 border-t border-slate-100 pt-5">
                            @csrf

                            <label for="service-{{ $rdv->id }}"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Service retenu après vérification
                            </label>

                            <select id="service-{{ $rdv->id }}"
                                    name="service_confirme"
                                    required
                                    class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                                @foreach ([
                                    'Médecine générale',
                                    'Maternité',
                                    'Médecine interne',
                                    'Dermatologie',
                                    'Ophtalmologie'
                                ] as $service)
                                    <option value="{{ $service }}"
                                        @selected($rdv->service_suggere === $service)>
                                        {{ $service }}
                                    </option>
                                @endforeach
                            </select>

                            <div class="mt-5 flex flex-wrap gap-3">
                                <button type="submit"
                                        class="rounded-xl bg-teal-700 px-5 py-3 font-semibold text-white hover:bg-teal-800">
                                    Confirmer le rendez-vous
                                </button>
                            </div>
                        </form>

                        <form method="POST"
                              action="{{ route('accueil.rendez-vous.refuser', $rdv) }}"
                              onsubmit="return confirm('Confirmer le refus de cette demande ?')"
                              class="mt-3">
                            @csrf

                            <button type="submit"
                                    class="rounded-xl border border-red-200 px-5 py-3 font-semibold text-red-700 hover:bg-red-50">
                                Refuser la demande
                            </button>
                        </form>

                    </article>
                @empty
                    <div class="mt-5 rounded-2xl border border-slate-100 bg-white p-8 text-center shadow-sm">
                        <h3 class="text-lg font-semibold text-slate-800">
                            Aucune demande en attente
                        </h3>

                        <p class="mt-2 text-slate-500">
                            Les nouvelles demandes des patients apparaîtront ici.
                        </p>
                    </div>
                @endforelse
            </section>
        </div>
    </main>
</x-app-layout>