<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-teal-700">
                MediLink · Prescription
            </p>
            <h2 class="mt-1 text-xl font-semibold text-slate-800">
                Nouvelle ordonnance
            </h2>
        </div>
    </x-slot>

    <main class="min-h-screen bg-[#F7F5F0] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl">

            <section class="rounded-3xl bg-[#0B4F6C] p-7 text-white">
                <h1 class="text-3xl font-bold">
                    Prescrire un traitement
                </h1>
                <p class="mt-3">
                    Patient : {{ $consultation->dossier->nom_complet }}
                </p>
                <p class="mt-1 text-sm text-white/80">
                    Dossier : {{ $consultation->dossier->numero_dossier }}
                </p>
            </section>

            @if ($errors->any())
                <div class="mt-5 rounded-xl bg-red-50 p-4 text-red-800">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($medicaments->isEmpty())
                <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
                    Aucun médicament actif n'est disponible dans le catalogue.
                    L'équipe pharmacie devra préparer le catalogue avant la prescription.
                </div>
            @else
                <form method="POST"
                      action="{{ route('soignant.ordonnance.store', $consultation) }}"
                      class="mt-7 space-y-6">
                    @csrf

                    <section class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">
                        <h2 class="text-xl font-bold text-slate-800">
                            Type d'ordonnance
                        </h2>

                        <div class="mt-5 grid gap-4 sm:grid-cols-2">
                            <label class="rounded-xl border p-4">
                                <input type="radio"
                                       name="type"
                                       value="simple"
                                       @checked(old('type', 'simple') === 'simple')
                                       required>
                                <span class="ml-2 font-semibold">Ordonnance simple</span>
                                <p class="mt-2 text-sm text-slate-500">
                                    Code actif jusqu'à la délivrance complète.
                                </p>
                            </label>

                            <label class="rounded-xl border p-4">
                                <input type="radio"
                                       name="type"
                                       value="renouvelable"
                                       @checked(old('type') === 'renouvelable')
                                       required>
                                <span class="ml-2 font-semibold">Ordonnance renouvelable</span>
                                <p class="mt-2 text-sm text-slate-500">
                                    Nombre de renouvellements et délai définis par le prescripteur.
                                </p>
                            </label>
                        </div>

                        <div class="mt-5 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="renouvellements_max"
                                       class="mb-2 block text-sm font-semibold text-slate-700">
                                    Nombre maximal de renouvellements
                                </label>
                                <input id="renouvellements_max"
                                       type="number"
                                       name="renouvellements_max"
                                       min="1"
                                       max="12"
                                       value="{{ old('renouvellements_max') }}"
                                       class="w-full rounded-xl border-slate-300">
                            </div>

                            <div>
                                <label for="delai_min_renouvellement_jours"
                                       class="mb-2 block text-sm font-semibold text-slate-700">
                                    Délai minimal entre renouvellements (jours)
                                </label>
                                <input id="delai_min_renouvellement_jours"
                                       type="number"
                                       name="delai_min_renouvellement_jours"
                                       min="1"
                                       max="365"
                                       value="{{ old('delai_min_renouvellement_jours') }}"
                                       class="w-full rounded-xl border-slate-300">
                            </div>
                        </div>
                    </section>

                    <section class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">
                        <h2 class="text-xl font-bold text-slate-800">
                            Médicaments prescrits
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Sélectionnez les médicaments et saisissez la posologie,
                            la quantité et la durée prescrites.
                        </p>

                        @for ($i = 0; $i < 5; $i++)
                            <div class="mt-6 rounded-xl border border-slate-200 p-4">
                                <h3 class="font-semibold text-slate-800">
                                    Médicament {{ $i + 1 }}
                                </h3>

                                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label class="mb-2 block text-sm font-medium">
                                            Médicament
                                        </label>

                                        <select name="medicaments[{{ $i }}][medicament_id]"
                                                class="w-full rounded-xl border-slate-300"
                                                @if ($i === 0) required @endif>
                                            <option value="">Sélectionner un médicament</option>

                                            @foreach ($medicaments as $medicament)
                                                <option value="{{ $medicament->id }}"
                                                    @selected(old("medicaments.$i.medicament_id") == $medicament->id)>
                                                    {{ $medicament->nom }}
                                                    — {{ $medicament->forme }}
                                                    {{ $medicament->dosage }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="mb-2 block text-sm font-medium">
                                            Posologie *
                                        </label>
                                        <input name="medicaments[{{ $i }}][posologie]"
                                               value="{{ old("medicaments.$i.posologie") }}"
                                               maxlength="255"
                                               placeholder="Instruction du prescripteur"
                                               class="w-full rounded-xl border-slate-300"
                                               @if ($i === 0) required @endif>
                                    </div>

                                    <div>
                                        <label class="mb-2 block text-sm font-medium">
                                            Quantité prescrite *
                                        </label>
                                        <input type="number"
                                               name="medicaments[{{ $i }}][quantite_prescrite]"
                                               min="1"
                                               max="10000"
                                               value="{{ old("medicaments.$i.quantite_prescrite") }}"
                                               class="w-full rounded-xl border-slate-300"
                                               @if ($i === 0) required @endif>
                                    </div>

                                    <div>
                                        <label class="mb-2 block text-sm font-medium">
                                            Durée (jours)
                                        </label>
                                        <input type="number"
                                               name="medicaments[{{ $i }}][duree_jours]"
                                               min="1"
                                               max="365"
                                               value="{{ old("medicaments.$i.duree_jours") }}"
                                               class="w-full rounded-xl border-slate-300">
                                    </div>

                                    <div>
                                        <label class="mb-2 block text-sm font-medium">
                                            Instructions complémentaires
                                        </label>
                                        <input name="medicaments[{{ $i }}][instructions]"
                                               value="{{ old("medicaments.$i.instructions") }}"
                                               maxlength="1000"
                                               class="w-full rounded-xl border-slate-300">
                                    </div>
                                </div>
                            </div>
                        @endfor
                    </section>

                    <button type="submit"
                            class="rounded-xl bg-teal-700 px-6 py-3 font-semibold text-white hover:bg-teal-800">
                        Générer l'ordonnance et télécharger le PDF
                    </button>
                </form>
            @endif
        </div>
    </main>
</x-app-layout>