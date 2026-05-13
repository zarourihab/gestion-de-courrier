{{-- resources/views/courriers/affecter.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Affecter le courrier N° {{ $courrier->numero_ordre }}/{{ $courrier->annee }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Résumé du courrier --}}
                <div class="mb-6 p-4 bg-gray-50 rounded text-sm">
                    <p><strong>Contribuable :</strong> {{ $courrier->nom_prenom }}</p>
                    <p><strong>Type :</strong> {{ $courrier->type_courrier }}</p>
                    <p><strong>Objet :</strong> {{ $courrier->objet }}</p>
                    <p><strong>Statut actuel :</strong> {{ $courrier->status }}</p>
                </div>

                {{-- Formulaire d'affectation --}}
                <form method="POST" action="{{ route('courriers.affecter.store', $courrier->id) }}">
                    @csrf

                    <div class="mb-4">
                        <label for="assigned_to" class="block text-sm font-medium text-gray-700 mb-1">
                            Affecter à :
                        </label>
                        <select name="assigned_to" id="assigned_to"
                                class="block w-full border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">-- Choisir un destinataire --</option>
                            @foreach($destinataires as $dest)
                                <option value="{{ $dest->id }}"
                                        @selected(old('assigned_to') == $dest->id)>
                                    {{ $dest->name }} — {{ $dest->role_label }}
                                    @if($dest->unite) ({{ $dest->unite }}) @endif
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_to')
                            <p class="mt-1 text-red-600 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 text-sm">
                            Confirmer l'affectation
                        </button>
                        <a href="{{ route('courriers.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 text-sm">
                            Annuler
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>