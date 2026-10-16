<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold text-slate-800">
                Mes rendez-vous
            </h2>

            <a href="{{ route('espace.patient') }}"
               class="text-sm font-semibold text-teal-700 hover:underline">
                ← Retour au tableau de bord
            </a>
        </div>
    </x-slot>

    <main class="min-h-screen bg-[#F7F5F0] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-4xl">

            <section class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">
                <p class="text-sm font-bold uppercase tracking-widest text-teal-700">
                    Nouvelle demande
                </p>

                <h1 class="mt-2 text-2xl font-bold text-slate-800">
                    Prendre un rendez-vous
                </h1>

                <p class="mt-2 leading-6 text-slate-600">
                    Décrivez votre besoin afin de proposer un service adapté.
                    L’accueil devra valider votre orientation et confirmer le rendez-vous.
                </p>

                @if (session('success'))
                    <div class="mt-5 rounded-xl bg-green-50 p-4 text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('urgence'))
                    <div role="alert" class="mt-5 rounded-xl border border-red-300 bg-red-50 p-4 text-red-800">
                        <p class="font-bold">Attention</p>
                        <p class="mt-1">{{ session('urgence') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-5 rounded-xl bg-red-50 p-4 text-red-700">
                        <p class="font-semibold">Veuillez corriger les erreurs :</p>
                        <ul class="mt-2 list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('patient.rendez-vous.store') }}"
                      class="mt-7 space-y-6">
                    @csrf

                    <div>
                        <label for="symptome_principal"
                               class="mb-2 block text-sm font-semibold text-slate-700">
                            Quel est le principal motif de votre visite ?
                        </label>

                        <select id="symptome_principal"
                                name="symptome_principal"
                                required
                                class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                            <option value="">Sélectionner une réponse</option>
                            <option value="fievre" @selected(old('symptome_principal') === 'fievre')>
                                Fièvre ou malaise courant
                            </option>
                            <option value="grossesse" @selected(old('symptome_principal') === 'grossesse')>
                                Grossesse ou suivi maternité
                            </option>
                            <option value="suivi_chronique" @selected(old('symptome_principal') === 'suivi_chronique')>
                                Suivi d'une maladie chronique
                            </option>
                            <option value="peau" @selected(old('symptome_principal') === 'peau')>
                                Problème de peau
                            </option>
                            <option value="vision" @selected(old('symptome_principal') === 'vision')>
                                Problème de vision
                            </option>
                            <option value="digestif" @selected(old('symptome_principal') === 'digestif')>
                                Problème digestif
                            </option>
                            <option value="signes_graves" @selected(old('symptome_principal') === 'signes_graves')>
                                Signe grave : difficulté à respirer, douleur thoracique ou saignement important
                            </option>
                        </select>

                        @error('symptome_principal')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-sm text-slate-500">
                            En cas de signe grave, n’attendez pas un rendez-vous programmé.
                        </p>
                    </div>

                    <div>
                        <label for="date_rendez_vous"
                               class="mb-2 block text-sm font-semibold text-slate-700">
                            Date et heure souhaitées
                        </label>

                        <input id="date_rendez_vous"
                               name="date_rendez_vous"
                               type="datetime-local"
                               min="{{ now()->format('Y-m-d\TH:i') }}"
                               value="{{ old('date_rendez_vous') }}"
                               required
                               class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">

                        @error('date_rendez_vous')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="motif"
                               class="mb-2 block text-sm font-semibold text-slate-700">
                            Décrivez votre besoin
                        </label>

                        <textarea id="motif"
                                  name="motif"
                                  rows="4"
                                  required
                                  minlength="5"
                                  maxlength="1000"
                                  placeholder="Décrivez brièvement ce qui motive la consultation..."
                                  class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">{{ old('motif') }}</textarea>

                        @error('motif')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rounded-xl bg-teal-50 p-4 text-sm leading-6 text-teal-900">
                        Le service suggéré sera examiné par l’accueil. Votre demande ne constitue
                        pas une confirmation de rendez-vous.
                    </div>

                    <button type="submit"
                            class="w-full rounded-xl bg-[#0B4F6C] px-5 py-3 font-semibold text-white hover:bg-[#083B51] sm:w-auto">
                        Envoyer ma demande
                    </button>
                </form>
            </section>

            <section class="mt-8 rounded-2xl bg-white p-6 shadow-sm sm:p-8">
                <h2 class="text-xl font-bold text-slate-800">
                    Historique de mes demandes
                </h2>

                @forelse ($rendezVous as $rdv)
                    <article class="mt-4 rounded-xl border border-slate-200 p-4">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="font-semibold text-slate-800">
                                    {{ $rdv->service_suggere }}
                                </h3>
                                <p class="mt-1 text-sm text-slate-600">
                                    {{ $rdv->date_rendez_vous->format('d/m/Y à H:i') }}
                                </p>
                            </div>

                            <span class="rounded-full bg-amber-50 px-3 py-1 text-sm text-amber-800">
                                {{ ucfirst(str_replace('_', ' ', $rdv->statut)) }}
                            </span>
                        </div>

                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            {{ $rdv->motif }}
                        </p>

                        @if ($rdv->service_confirme)
                            <p class="mt-2 text-sm font-medium text-teal-800">
                                Service confirmé : {{ $rdv->service_confirme }}
                            </p>
                        @endif
                    </article>
                @empty
                    <p class="mt-4 text-slate-500">
                        Vous n’avez pas encore envoyé de demande.
                    </p>
                @endforelse
            </section>

        </div>
    </main>
</x-app-layout>