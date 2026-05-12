{{-- resources/views/auth/register.blade.php --}}
<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Nom -->
        <div>
            <x-input-label for="name" :value="__('Nom complet')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name"
                          :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                          :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Rôle -->
        <div class="mt-4">
            <x-input-label for="role" value="Rôle" />
            <select id="role" name="role"
                    class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                <option value="">-- Choisir un rôle --</option>
                <option value="chef_service"     @selected(old('role')=='chef_service')>Chef de Service</option>
                <option value="chef_subdivision" @selected(old('role')=='chef_subdivision')>Chef de Subdivision</option>
                <option value="chef_section"     @selected(old('role')=='chef_section')>Chef de Section</option>
                <option value="gestionnaire"     @selected(old('role')=='gestionnaire')>Gestionnaire</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- Unité structurelle -->
        <div class="mt-4">
            <x-input-label for="unite" value="Unité structurelle" />
            <x-text-input id="unite" class="block mt-1 w-full" type="text" name="unite"
                          :value="old('unite')" placeholder="Ex: Subdivision Gueliz, Section TVA…" />
            <x-input-error :messages="$errors->get('unite')" class="mt-2" />
        </div>

        <!-- Mot de passe -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Mot de passe')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirmation -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirmer le mot de passe')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                          name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md"
               href="{{ route('login') }}">
                {{ __('Déjà inscrit ?') }}
            </a>
            <x-primary-button class="ms-4">
                {{ __('S\'inscrire') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>