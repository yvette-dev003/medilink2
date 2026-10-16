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
</x-app-layout>