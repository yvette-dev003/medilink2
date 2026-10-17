<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-teal-700">
                    MediLink · Consultation
                </p>
                <h2 class="mt-1 text-xl font-semibold text-slate-800">
                    Dossier de consultation
                </h2>
            </div>

            <a href="{{ route('espace.soignant') }}"
               class="text-sm font-semibold text-teal-700 hover:underline">
                ← Retour à la file d'attente
            </a>
        </div>
    </x-slot>

    <main class="min-h-screen bg-[#F7F5F0] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-6xl">

            <section class="rounded-3xl bg-[#0B4F6C] p-7 text-white">
                <p class="text-xs font-bold uppercase tracking-widest text-teal-100">
                    Informations du patient
                </p>

                <h1 class="mt-3 text-3xl font-bold">
                    {{ $dossier->nom_complet }}
                </h1>

                <p class="mt-2">
                    Dossier : {{ $dossier->numero_dossier }}
                </p>

                <p class="mt-1 text-sm text-white/80">
                    Rendez-vous du
                    {{ $rendezVous->date_rendez_vous->format('d/m/Y à H:i') }}
                </p>
            </section>

            @if (session('success'))
                <div class="mt-5 rounded-xl bg-green-50 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-5 rounded-xl bg-red-50 p-4 text-red-800">
                    <p class="font-semibold">Vérifiez les informations :</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($consultation->est_cloture)
                <section class="mt-7 rounded-2xl border border-green-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="rounded-xl bg-green-50 p-4 text-green-900">
                        <p class="font-bold">Consultation clôturée et signée</p>

                        <p class="mt-2 text-sm">
                            Signataire : {{ $consultation->signature_nom }}
                            ({{ $consultation->signature_role }})
                        </p>

                        <p class="mt-1 text-sm">
                            Date de signature :
                            {{ $consultation->signe_at?->format('d/m/Y à H:i') }}
                        </p>
                    </div>

                    <h2 class="mt-6 text-xl font-bold text-slate-800">
                        Informations cliniques
                    </h2>

                    <div class="mt-4 rounded-xl bg-slate-50 p-4">
                        <p class="font-semibold text-slate-700">Symptômes</p>
                        <p class="mt-2 whitespace-pre-line text-slate-600">
                            {{ $consultation->symptomes }}
                        </p>
                    </div>

                    <div class="mt-4 rounded-xl bg-slate-50 p-4">
                        <p class="font-semibold text-slate-700">Diagnostic</p>
                        <p class="mt-2 whitespace-pre-line text-slate-600">
                            {{ $consultation->diagnostic }}
                        </p>
                    </div>

                    <div class="mt-4 rounded-xl bg-teal-50 p-4">
                        <p class="font-semibold text-teal-900">
                            Informations destinées au patient
                        </p>
                        <p class="mt-2 whitespace-pre-line text-teal-900">
                            {{ $consultation->partie_visible_patient }}
                        </p>
                    </div>

                    <p class="mt-5 text-sm text-slate-500">
                        Cette consultation est verrouillée. Une correction ne doit
                        pas modifier le document signé ; elle devra être enregistrée
                        comme un complément daté.
                    </p>

                    <div class="mt-6">
                    @if ($consultation->ordonnance)
                        <a href="{{ route('soignant.ordonnance.pdf', $consultation->ordonnance) }}"
                        class="inline-flex rounded-xl bg-teal-700 px-5 py-3 font-semibold text-white">
                            Télécharger l'ordonnance
                        </a>
                    @else
                        <a href="{{ route('soignant.ordonnance.create', $consultation) }}"
                        class="inline-flex rounded-xl bg-teal-700 px-5 py-3 font-semibold text-white">
                            Créer une ordonnance
                        </a>
                    @endif
                </div>
                </section>

            @else
                <form method="POST"
                      action="{{ route('soignant.consultation.enregistrer', $consultation) }}"
                      class="mt-7 space-y-6">
                    @csrf

                    <section class="rounded-2xl border border-teal-100 bg-white p-6 shadow-sm sm:p-8">
                        <div class="flex items-start gap-3">
                            <div class="rounded-xl bg-teal-50 p-3 text-xl">
                                🩺
                            </div>

                            <div>
                                <h2 class="text-xl font-bold text-slate-800">
                                    Zone 1 — Informations visibles par le patient
                                </h2>

                                <p class="mt-2 text-sm leading-6 text-slate-600">
                                    Les symptômes, le diagnostic et les informations
                                    destinées au patient constituent le contenu clinique communicable.
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 space-y-5">
                            <div>
                                <label for="symptomes"
                                       class="mb-2 block text-sm font-semibold text-slate-700">
                                    Symptômes *
                                </label>

                                <textarea id="symptomes"
                                          name="symptomes"
                                          rows="3"
                                          required
                                          class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">{{ old('symptomes', $consultation->symptomes) }}</textarea>
                            </div>

                            <div>
                                <label for="diagnostic"
                                       class="mb-2 block text-sm font-semibold text-slate-700">
                                    Diagnostic *
                                </label>

                                <textarea id="diagnostic"
                                          name="diagnostic"
                                          rows="3"
                                          class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">{{ old('diagnostic', $consultation->diagnostic) }}</textarea>
                            </div>

                            <div>
                                <label for="partie_visible_patient"
                                       class="mb-2 block text-sm font-semibold text-slate-700">
                                    Observations et informations destinées au patient *
                                </label>

                                <textarea id="partie_visible_patient"
                                          name="partie_visible_patient"
                                          rows="4"
                                          class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600">{{ old('partie_visible_patient', $consultation->partie_visible_patient) }}</textarea>
                            </div>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-amber-200 bg-white p-6 shadow-sm sm:p-8">
                        <div class="flex items-start gap-3">
                            <div class="rounded-xl bg-amber-50 p-3 text-xl">
                                🔒
                            </div>

                            <div>
                                <h2 class="text-xl font-bold text-slate-800">
                                    Zone 2 — Notes internes de l'équipe
                                </h2>

                                <p class="mt-2 text-sm leading-6 text-slate-600">
                                    Cette zone est réservée au personnel soignant.
                                    Ne recopiez pas son contenu dans la partie visible du patient.
                                </p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <label for="notes_internes"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Notes internes
                            </label>

                            <textarea id="notes_internes"
                                      name="notes_internes"
                                      rows="5"
                                      class="w-full rounded-xl border-amber-300 focus:border-amber-500 focus:ring-amber-500">{{ old('notes_internes', $consultation->notes_internes) }}</textarea>
                        </div>
                    </section>

                    <section class="rounded-2xl bg-white p-6 shadow-sm">
                        <p class="text-sm leading-6 text-slate-600">
                            La signature clôture la consultation et empêche sa
                            modification ultérieure. Vérifiez les informations avant
                            de signer.
                        </p>

                        <div class="mt-5 flex flex-wrap gap-3">
                            <button type="submit"
                                    name="action"
                                    value="sauvegarder"
                                    class="rounded-xl border border-slate-300 px-5 py-3 font-semibold text-slate-700 hover:bg-slate-50">
                                Enregistrer le brouillon
                            </button>

                            <button type="submit"
                                    name="action"
                                    value="cloturer"
                                    onclick="return confirm('Confirmer la signature et la clôture définitive de cette consultation ?')"
                                    class="rounded-xl bg-teal-700 px-5 py-3 font-semibold text-white hover:bg-teal-800">
                                Clôturer et signer
                            </button>
                        </div>
                    </section>
                </form>
            @endif

        </div>
    </main>
</x-app-layout>