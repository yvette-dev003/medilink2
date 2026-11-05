
<x-app-layout>

    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-[#159A8A]">
                MediLink · Caisse
            </p>
            <h2 class="mt-1 text-xl font-semibold text-[#2A3B47]">
                Gestion des paiements
            </h2>
        </div>
    </x-slot>

    <main class="min-h-screen bg-[#F7F5F0] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-7">

            <section class="rounded-3xl bg-[#0B4F6C] p-7 text-white sm:p-9">
                <p class="text-sm font-bold uppercase tracking-widest text-teal-100">
                    Espace agent de caisse
                </p>

                <h1 class="mt-3 text-3xl font-bold">
                    {{ now()->hour < 12 ? 'Bonjour' : (now()->hour < 18 ? 'Bon après-midi' : 'Bonsoir') }},
                    {{ auth()->user()->name }} !
                </h1>

                <p class="mt-3 max-w-2xl leading-7 text-white/85">
                    Enregistrez les paiements des patients, gérez les
                    acomptes et les soldes, puis éditez les factures.
                </p>
            </section>


            @if (session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif


            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-5 text-[#C65B4E]">
                    <p class="font-semibold">Vérifiez les informations :</p>

                    <ul class="mt-2 list-inside list-disc text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            {{-- ENREGISTRER UN PAIEMENT --}}
            <section class="rounded-2xl border border-[#E2DED3] bg-white p-6 shadow-sm sm:p-8">

                <p class="text-xs font-bold uppercase tracking-wider text-[#159A8A]">
                    Encaissement
                </p>

                <h2 class="mt-2 text-xl font-bold text-[#2A3B47]">
                    Enregistrer un paiement en espèces
                </h2>

                <p class="mt-2 text-sm leading-6 text-[#2A3B47]/70">
                    Sélectionnez le rendez-vous correspondant au patient
                    et renseignez le montant réellement encaissé.
                </p>

                <form method="POST"
                      action="{{ route('caisse.paiements.store') }}"
                      class="mt-6 space-y-5">

                    @csrf

                    <div>
                        <label for="rendez_vous_id"
                               class="mb-2 block text-sm font-semibold text-[#2A3B47]">
                            Patient et rendez-vous *
                        </label>

                        <select id="rendez_vous_id"
                                name="rendez_vous_id"
                                required
                                class="w-full rounded-xl border-[#E2DED3] px-4 py-3 focus:border-[#159A8A] focus:ring-[#159A8A]">

                            <option value="">Sélectionner un rendez-vous</option>

                            @foreach ($rendezVous as $rdv)
                                <option value="{{ $rdv->id }}"
                                    @selected(old('rendez_vous_id') == $rdv->id)>

                                    {{ $rdv->user?->name ?? 'Patient non renseigné' }}
                                    — {{ $rdv->service_confirme ?? $rdv->service_suggere ?? 'Service non précisé' }}
                                    — {{ $rdv->date_rendez_vous?->format('d/m/Y H:i') ?? 'Date non précisée' }}

                                </option>
                            @endforeach

                        </select>

                        @if ($rendezVous->isEmpty())
                            <p class="mt-2 text-sm text-[#D68A3C]">
                                Aucun rendez-vous non soldé n'est disponible
                                pour le moment.
                            </p>
                        @endif

                    </div>


                    <div class="grid gap-5 sm:grid-cols-2">

                        <div>
                            <label for="type_acte"
                                   class="mb-2 block text-sm font-semibold text-[#2A3B47]">
                                Type d'acte *
                            </label>

                            <select id="type_acte"
                                    name="type_acte"
                                    required
                                    class="w-full rounded-xl border-[#E2DED3] px-4 py-3 focus:border-[#159A8A] focus:ring-[#159A8A]">

                                <option value="consultation_simple"
                                    @selected(old('type_acte') === 'consultation_simple')>
                                    Consultation simple
                                </option>

                                <option value="hospitalisation"
                                    @selected(old('type_acte') === 'hospitalisation')>
                                    Hospitalisation
                                </option>

                                <option value="chirurgie"
                                    @selected(old('type_acte') === 'chirurgie')>
                                    Chirurgie
                                </option>

                            </select>
                        </div>


                        <div>
                            <label for="nature"
                                   class="mb-2 block text-sm font-semibold text-[#2A3B47]">
                                Nature du paiement *
                            </label>

                            <select id="nature"
                                    name="nature"
                                    required
                                    class="w-full rounded-xl border-[#E2DED3] px-4 py-3 focus:border-[#159A8A] focus:ring-[#159A8A]">

                                <option value="integral"
                                    @selected(old('nature', 'integral') === 'integral')>
                                    Paiement intégral
                                </option>

                                <option value="acompte"
                                    @selected(old('nature') === 'acompte')>
                                    Acompte
                                </option>

                                <option value="solde"
                                    @selected(old('nature') === 'solde')>
                                    Solde
                                </option>

                            </select>
                        </div>


                        <div>
                            <label for="montant"
                                   class="mb-2 block text-sm font-semibold text-[#2A3B47]">
                                Montant encaissé (FCFA) *
                            </label>

                            <input id="montant"
                                   name="montant"
                                   type="number"
                                   min="1"
                                   max="999999999"
                                   step="1"
                                   value="{{ old('montant') }}"
                                   required
                                   placeholder="Ex. : 5000"
                                   class="w-full rounded-xl border-[#E2DED3] px-4 py-3 focus:border-[#159A8A] focus:ring-[#159A8A]">
                        </div>


                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#2A3B47]">
                                Mode de paiement
                            </label>

                            <input type="text"
                                   value="Espèces"
                                   readonly
                                   class="w-full rounded-xl border-[#E2DED3] bg-[#F7F5F0] px-4 py-3 text-[#2A3B47]">
                        </div>

                    </div>


                    <div>
                        <label for="motif"
                               class="mb-2 block text-sm font-semibold text-[#2A3B47]">
                            Commentaire
                        </label>

                        <input id="motif"
                               name="motif"
                               type="text"
                               maxlength="255"
                               value="{{ old('motif') }}"
                               placeholder="Ex. : Paiement reçu à la caisse"
                               class="w-full rounded-xl border-[#E2DED3] px-4 py-3 focus:border-[#159A8A] focus:ring-[#159A8A]">
                    </div>


                    <div class="border-t border-[#E2DED3] pt-5">
                        <button type="submit"
                                @disabled($rendezVous->isEmpty())
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#0B4F6C] px-7 py-3.5 font-semibold text-white shadow-sm transition hover:bg-[#083E55] disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M5 13l4 4L19 7"/>
                            </svg>

                            Confirmer l'encaissement

                        </button>
                    </div>

                </form>

            </section>


            {{-- HISTORIQUE DES PAIEMENTS --}}
            <section class="overflow-hidden rounded-2xl border border-[#E2DED3] bg-white shadow-sm">

                <div class="border-b border-[#E2DED3] p-6">

                    <p class="text-xs font-bold uppercase tracking-wider text-[#159A8A]">
                        Traçabilité financière
                    </p>

                    <h2 class="mt-2 text-xl font-bold text-[#2A3B47]">
                        Historique des paiements
                    </h2>

                </div>


                <div class="overflow-x-auto">

                    <table class="w-full min-w-[850px] text-left text-sm">

                        <thead class="bg-[#0B4F6C] text-white">
                            <tr>
                                <th class="p-4">Référence</th>
                                <th class="p-4">Patient</th>
                                <th class="p-4">Type d'acte</th>
                                <th class="p-4">Nature</th>
                                <th class="p-4">Montant</th>
                                <th class="p-4">Date</th>
                                <th class="p-4">Facture</th>
                            </tr>
                        </thead>


                        <tbody class="divide-y divide-[#E2DED3]">

                            @forelse ($paiements as $paiement)

                                <tr class="hover:bg-[#F7F5F0]">

                                    <td class="p-4 font-semibold text-[#0B4F6C]">
                                        {{ $paiement->reference }}
                                    </td>

                                    <td class="p-4">
                                        {{ $paiement->user?->name ?? 'Patient indisponible' }}
                                    </td>

                                    <td class="p-4">
                                        {{ str_replace('_', ' ', ucfirst($paiement->type_acte)) }}
                                    </td>

                                    <td class="p-4">
                                        {{ ucfirst($paiement->nature) }}
                                    </td>

                                    <td class="p-4 font-semibold">
                                        {{ number_format((float) $paiement->montant, 0, ',', ' ') }}
                                        FCFA
                                    </td>

                                    <td class="p-4">
                                        {{ $paiement->paye_at?->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="p-4">

                                        <a href="{{ route('caisse.paiements.facture', $paiement) }}"
                                           target="_blank"
                                           class="font-semibold text-[#0B4F6C] underline">
                                            Voir la facture
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7"
                                        class="p-7 text-center text-[#2A3B47]/60">
                                        Aucun paiement enregistré.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </section>


            <footer class="pb-4 text-center text-xs text-[#2A3B47]/50">
                MediLink · Caisse et facturation
            </footer>

        </div>
    </main>

</x-app-layout>
