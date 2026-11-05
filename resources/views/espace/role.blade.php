<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            MediLink — {{ $titre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
                <div class="border-b border-gray-200 bg-white p-8">
                    <p class="text-sm font-semibold uppercase tracking-widest text-teal-700">
                        Plateforme de santé
                    </p>

                    <h1 class="mt-3 text-3xl font-bold text-slate-800">
                        Bienvenue, {{ auth()->user()->name }} !
                    </h1>

                    <p class="mt-3 text-gray-600">
                        Vous êtes connecté à votre espace MediLink.
                    </p>

                    <div class="mt-6 rounded-xl bg-teal-50 p-5">
                        <p class="font-semibold text-teal-900">
                            Votre rôle :
                            {{ auth()->user()->getRoleNames()->first() }}
                        </p>

                        <p class="mt-2 text-sm text-teal-800">
                            Votre espace est protégé par un contrôle d’accès
                            basé sur votre rôle.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @if(auth()->user()->hasRole('admin_general'))

        <section class="mx-auto mt-8 max-w-7xl px-6 pb-8">

            <div class="rounded-2xl border border-[#E2DED3] bg-white p-7 shadow-sm">

                <p class="text-xs font-bold uppercase tracking-widest text-[#159A8A]">
                    Administration générale
                </p>

                <h2 class="mt-2 text-2xl font-bold text-[#0B4F6C]">
                    Gestion des pharmacies partenaires
                </h2>

                <p class="mt-3 max-w-2xl text-sm leading-6 text-[#2A3B47]">
                    Consultez les demandes d'inscription des pharmacies,
                    vérifiez leurs informations et leurs numéros de licence,
                    puis validez ou refusez leur accès au circuit des ordonnances.
                </p>

                <a href="{{ route('admin.pharmacies-partenaires.index') }}"
                class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#0B4F6C] px-6 py-3.5 font-semibold text-white shadow-sm transition hover:bg-[#083E55]">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9 12l2 2 4-4m5.6-4.2A11.9 11.9 0 0112 3.5a11.9 11.9 0 01-8.6 2.3A12 12 0 003 9c0 5.2 3.5 9.6 9 11.5 5.5-1.9 9-6.3 9-11.5a12 12 0 00-.4-3.2z"/>
                    </svg>

                    Gérer les pharmacies partenaires

                </a>

            </div>

        </section>

    @endif


    @if(auth()->user()->hasRole('agent_caisse'))

        <section class="mx-auto mt-8 max-w-7xl px-6 pb-8">

            <div class="rounded-2xl border border-[#E2DED3] bg-white p-7 shadow-sm">

                <p class="text-xs font-bold uppercase tracking-widest text-[#159A8A]">
                    Gestion financière
                </p>

                <h2 class="mt-2 text-2xl font-bold text-[#0B4F6C]">
                    Espace caisse
                </h2>

                <p class="mt-3 text-sm leading-6 text-[#2A3B47]">
                    Enregistrez les paiements en espèces, gérez les acomptes
                    et les soldes, puis générez les factures des patients.
                </p>

                <a href="{{ route('caisse.paiements.index') }}"
                class="mt-6 inline-flex rounded-xl bg-[#0B4F6C] px-6 py-3.5 font-semibold text-white hover:bg-[#083E55]">
                    Accéder à la caisse
                </a>

            </div>

        </section>

    @endif

</x-app-layout>