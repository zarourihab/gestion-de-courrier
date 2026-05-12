<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Courriers Arrivés / En Attente
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- 📌 Table --}}
            <div class="bg-white shadow-md rounded-lg overflow-hidden">

                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">N°</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Nom & Prénom</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Objet</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Destination</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Statut</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Date</th>
                            <th class="px-4 py-2 text-center text-sm font-medium text-gray-600">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">

                        @forelse($courriers as $courrier)
                            <tr>
                                <td class="px-4 py-2">
                                    {{ $courrier->numero_ordre }}/{{ $courrier->annee }}
                                </td>

                                <td class="px-4 py-2">
                                    {{ $courrier->nom_prenom }}
                                </td>

                                <td class="px-4 py-2">
                                    {{ $courrier->objet }}
                                </td>

                                <td class="px-4 py-2">
                                    {{ $courrier->destination }}
                                </td>

                                <td class="px-4 py-2">
                                    <span class="px-2 py-1 text-xs rounded 
                                        {{ $courrier->status == 'en_attente' ? 'bg-yellow-200 text-yellow-800' : '' }}
                                        {{ $courrier->status == 'traite' ? 'bg-green-200 text-green-800' : '' }}
                                        {{ $courrier->status == 'rejete' ? 'bg-red-200 text-red-800' : '' }}
                                    ">
                                        {{ $courrier->status }}
                                    </span>
                                </td>

                                <td class="px-4 py-2">
                                    {{ $courrier->date_reception }}
                                </td>

                                <td class="px-4 py-2 text-center">

                                    <a href="{{ route('courriers.show', $courrier->id) }}"
                                       class="text-blue-600 hover:underline">
                                        Voir
                                    </a>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-6 text-gray-500">
                                    Aucun courrier trouvé
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>
</x-app-layout>