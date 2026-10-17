<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-teal-700">
                MediLink · Personnel de santé
            </p>
            <h2 class="mt-1 text-xl font-semibold text-slate-800">
                File d'attente et consultations
            </h2>
        </div>
    </x-slot>

    <main class="min-h-screen bg-[#F7F5F0] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">

            <section class="rounded-3xl bg-[#0B4F6C] p-7 text-white sm:p-9">
                <p class="text-sm font-bold uppercase tracking-widest text-teal-100">
                    Espace soignant
                </p>

                <h1 class="mt-3 text-3xl font-bold">
                    {{ now()->hour < 12 ? 'Bonjour' : (now()->hour < 18 ? 'Bon après-midi' : 'Bonsoir') }},
                    {{ auth()->user()->name }} !
                </h1>

                <p class="mt-3 max-w-2xl leading-7 text-white/85">
                    Consultez les rendez-vous confirmés, demandez l'autorisation
                    du patient et documentez les consultations dont vous assurez
                    la prise en charge.
                </p>
            </section>

            @foreach (['success', 'warning', 'error'] as $type)
                @if (session($type))
                    <div class="mt-5 rounded-xl p-4
                        {{ $type === 'error' ? 'bg-red-50 text-red-800' : ($type === 'warning' ? 'bg-amber-50 text-amber-900' : 'bg-green-50 text-green-800') }}">
                        {{ session($type) }}
                    </div>
                @endif
            @endforeach

            @if ($errors->any())
                <div class="mt-5 rounded-xl bg-red-50 p-4 text-red-800">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="mt-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-2xl font-bold text-slate-800">
                        Rendez-vous confirmés
                    </h2>

                    <span class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm">
                        {{ $rendezVous->count() }} rendez-vous
                    </span>
                </div>

                @forelse ($rendezVous as $rdv)
                    @php
                        $dossier = $dossiers->get($rdv->user_id);
                        $demande = $dossier
                            ? $demandes->get($dossier->id)
                            : null;
                        $consultation = $consultations->get($rdv->id);
                    @endphp

                    <article class="mt-5 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm sm:p-7">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-teal-700">
                                    Rendez-vous nº {{ $rdv->id }}
                                </p>

                                <h3 class="mt-2 text-xl font-bold text-slate-800">
                                    {{ $rdv->user->name ?? 'Patient non identifié' }}
                                </h3>

                                <p class="mt-2 text-sm text-slate-600">
                                    Date :
                                    {{ $rdv->date_rendez_vous->format('d/m/Y à H:i') }}
                                </p>

                                <p class="mt-1 text-sm text-slate-600">
                                    Service :
                                    {{ $rdv->service_confirme ?? $rdv->service_suggere }}
                                </p>
                            </div>

                            <span class="rounded-full bg-teal-50 px-3 py-2 text-sm font-semibold text-teal-800">
                                Confirmé
                            </span>
                        </div>

                        <div class="mt-5 border-t border-slate-100 pt-5">
                            @if (!$dossier)
                                <p class="rounded-xl bg-amber-50 p-4 text-sm leading-6 text-amber-900">
                                    Aucun dossier numérique n'est relié à ce compte.
                                    L'accueil doit vérifier l'identité et rattacher le
                                    dossier avant le début de la consultation.
                                </p>

                            @elseif ($consultation && $consultation->soignant_id !== auth()->id())
                                <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-700">
                                    Ce rendez-vous est déjà pris en charge par un autre professionnel.
                                </p>

                            @elseif ($demande && $demande->statut === 'accepte')
                                <p class="mb-4 rounded-xl bg-green-50 p-4 text-sm text-green-800">
                                    Autorisation du patient accordée.
                                </p>

                                <a href="{{ route('soignant.consultation', $rdv) }}"
                                   class="inline-flex rounded-xl bg-teal-700 px-5 py-3 font-semibold text-white hover:bg-teal-800">
                                    {{ $consultation ? 'Ouvrir la consultation' : 'Commencer la consultation' }}
                                </a>

                            @elseif ($demande && $demande->statut === 'en_attente')
                                <p class="rounded-xl bg-amber-50 p-4 text-sm text-amber-900">
                                    Votre demande d'accès a été envoyée. Attendez la
                                    réponse du patient avant d'ouvrir son dossier.
                                </p>

                            @else
                                @if ($demande && $demande->statut === 'refuse')
                                    <p class="mb-4 rounded-xl bg-red-50 p-4 text-sm text-red-800">
                                        Le patient a refusé la demande précédente.
                                    </p>
                                @endif

                                <form method="POST"
                                      action="{{ route('soignant.acces.demander', $rdv) }}"
                                      class="space-y-4">
                                    @csrf

                                    <div>
                                        <label for="motif-{{ $rdv->id }}"
                                               class="mb-2 block text-sm font-semibold text-slate-700">
                                            Motif de la demande d'accès
                                        </label>

                                        <textarea id="motif-{{ $rdv->id }}"
                                                  name="motif"
                                                  rows="2"
                                                  required
                                                  minlength="10"
                                                  maxlength="500"
                                                  placeholder="Ex. : consultation liée au rendez-vous confirmé..."
                                                  class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">{{ old('motif') }}</textarea>
                                    </div>

                                    <button type="submit"
                                            class="rounded-xl bg-[#0B4F6C] px-5 py-3 font-semibold text-white hover:bg-[#083B51]">
                                        Demander l'autorisation du patient
                                    </button>
                                </form>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="mt-5 rounded-2xl bg-white p-8 text-center shadow-sm">
                        <h3 class="text-lg font-semibold text-slate-800">
                            Aucun rendez-vous confirmé
                        </h3>

                        <p class="mt-2 text-slate-500">
                            Les rendez-vous confirmés apparaîtront ici.
                        </p>
                    </div>
                @endforelse
            </section>

        </div>
    </main>
</x-app-layout>