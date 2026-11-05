
<x-app-layout>

    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-[#159A8A]">
                MediLink · Administration générale
            </p>

            <h2 class="mt-1 text-xl font-semibold text-[#2A3B47]">
                Validation des pharmacies partenaires
            </h2>
        </div>
    </x-slot>

    <main class="min-h-screen bg-[#F7F5F0] px-4 py-8 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-7xl space-y-7">

            {{-- PRÉSENTATION --}}
            <section class="rounded-3xl bg-[#0B4F6C] p-7 text-white sm:p-9">

                <p class="text-sm font-bold uppercase tracking-widest text-teal-100">
                    Gestion des partenaires
                </p>

                <h1 class="mt-3 text-3xl font-bold">
                    Pharmacies partenaires
                </h1>

                <p class="mt-3 max-w-2xl leading-7 text-white/85">
                    Consultez les demandes d'inscription et vérifiez
                    les informations des pharmacies avant de leur
                    autoriser l'accès au circuit des ordonnances.
                </p>

            </section>


            {{-- MESSAGE --}}
            @if (session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif


            {{-- LISTE DES PHARMACIES --}}
            <section class="overflow-hidden rounded-2xl border border-[#E2DED3] bg-white shadow-sm">

                <div class="border-b border-[#E2DED3] p-6">

                    <p class="text-xs font-bold uppercase tracking-wider text-[#159A8A]">
                        Registre des partenaires
                    </p>

                    <h2 class="mt-2 text-xl font-bold text-[#2A3B47]">
                        Pharmacies inscrites
                    </h2>

                    <p class="mt-2 text-sm text-[#2A3B47]/70">
                        Les inscriptions en attente sont présentées en priorité.
                    </p>

                </div>


                <div class="overflow-x-auto">

                    <table class="w-full min-w-[900px] text-left text-sm">

                        <thead class="bg-[#0B4F6C] text-white">

                            <tr>
                                <th class="p-4">Pharmacie</th>
                                <th class="p-4">Compte utilisateur</th>
                                <th class="p-4">Localisation</th>
                                <th class="p-4">Numéro de licence</th>
                                <th class="p-4">Inscription</th>
                                <th class="p-4">Statut</th>
                                <th class="p-4">Actions</th>
                            </tr>

                        </thead>


                        <tbody class="divide-y divide-[#E2DED3]">

                            @forelse ($pharmacies as $pharmacie)

                                <tr class="hover:bg-[#F7F5F0]">

                                    <td class="p-4 font-semibold text-[#2A3B47]">
                                        {{ $pharmacie->nom }}
                                    </td>

                                    <td class="p-4 text-[#2A3B47]/75">
                                        {{ $pharmacie->user?->email ?? 'Compte indisponible' }}
                                    </td>

                                    <td class="p-4 text-[#2A3B47]/75">
                                        {{ $pharmacie->localisation }}
                                    </td>

                                    <td class="p-4 font-medium">
                                        {{ $pharmacie->numero_licence }}
                                    </td>

                                    <td class="p-4">
                                        {{ $pharmacie->created_at?->format('d/m/Y') }}
                                    </td>

                                    <td class="p-4">

                                        @if ($pharmacie->statut === 'active')

                                            <span class="rounded-full bg-[#159A8A]/15 px-3 py-1 text-xs font-semibold text-[#117C70]">
                                                Active
                                            </span>

                                        @elseif ($pharmacie->statut === 'en_attente')

                                            <span class="rounded-full bg-[#D68A3C]/15 px-3 py-1 text-xs font-semibold text-[#9B5B12]">
                                                En attente
                                            </span>

                                        @else

                                            <span class="rounded-full bg-[#C65B4E]/15 px-3 py-1 text-xs font-semibold text-[#C65B4E]">
                                                Refusée
                                            </span>

                                        @endif

                                    </td>

                                    <td class="p-4">

                                        @if ($pharmacie->statut === 'en_attente')

                                            <div class="flex flex-wrap gap-2">

                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.pharmacies-partenaires.valider', $pharmacie) }}"
                                                    onsubmit="return confirm('Confirmer la validation de cette pharmacie ?')">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="rounded-lg bg-[#159A8A] px-3 py-2 text-xs font-semibold text-white hover:bg-[#117C70]">

                                                        Valider

                                                    </button>

                                                </form>


                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.pharmacies-partenaires.refuser', $pharmacie) }}"
                                                    onsubmit="return confirm('Confirmer le refus de cette inscription ?')">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="rounded-lg bg-[#C65B4E] px-3 py-2 text-xs font-semibold text-white hover:bg-red-800">

                                                        Refuser

                                                    </button>

                                                </form>

                                            </div>

                                        @else

                                            <span class="text-xs text-[#2A3B47]/50">
                                                Demande traitée
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7"
                                        class="p-8 text-center text-[#2A3B47]/60">

                                        Aucune pharmacie partenaire inscrite pour le moment.

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <div class="border-t border-[#E2DED3] p-5">
                    {{ $pharmacies->links() }}
                </div>

            </section>

        </div>

    </main>

</x-app-layout>
