@extends('admin.layout')

@section('title', 'Modifier utilisateur')
@section('content')
<div class="page-title">✏️ Modifier l'utilisateur : {{ $user->name }}</div>

<div style="display:flex; justify-content:center; align-items:flex-start;">
<div class="admin-card" style="width:600px;">

    <form method="POST" action="{{ route('admin.utilisateurs.update', $user->id) }}">
        @csrf @method('PUT')

        <div class="form-group">
            <label>Login (Email) *</label>
            <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                   value="{{ old('email', $user->email) }}">
            @if($errors->has('email'))
                <div class="invalid-feedback">{{ $errors->first('email') }}</div>
            @endif
        </div>

        <div class="form-group">
            <label>Mot de passe <small style="font-weight:normal;">(laisser vide pour ne pas changer)</small></label>
            <input type="password" name="password" class="form-control" placeholder="Minimum 6 caractères">
        </div>

        <div class="form-group">
            <label>Confirmer le nouveau mot de passe</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Répéter le mot de passe">
        </div>

        <div class="form-group">
            <label>Nom & Prénom *</label>
            <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                   value="{{ old('name', $user->name) }}">
            @if($errors->has('name'))
                <div class="invalid-feedback">{{ $errors->first('name') }}</div>
            @endif
        </div>

        <div class="form-group">
            <label>Unité structurelle <small style="font-weight:normal; color:#0288D1;">(choisir selon le rôle)</small></label>
            @if($user->unite)
                <div style="font-size:12px; color:#0277BD; margin-bottom:6px; background:#E1F5FE; padding:5px 10px; border-radius:4px;">
                    📍 Actuelle : <strong>{{ $user->unite }}</strong>
                </div>
            @endif
            <input type="text" id="unite-search-edit" placeholder="🔍 Filtrer les unités..."
                   oninput="filterUniteOptionsEdit(this.value)"
                   class="form-control" style="margin-bottom:6px;">
            <select name="unite" id="unite-select-edit" class="form-control" size="6">
                <option value="">-- Aucune unité --</option>
                @foreach($allUnites as $typeName => $unitList)
                    <optgroup label="{{ $typeName }}">
                        @foreach($unitList as $unit)
                            <option value="{{ $unit }}" {{ old('unite', $user->unite) == $unit ? 'selected' : '' }}>{{ $unit }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </div>
        <script>
        function filterUniteOptionsEdit(query) {
            const q = query.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
            const select = document.getElementById('unite-select-edit');
            Array.from(select.querySelectorAll('option')).forEach(opt => {
                if (!opt.value) return;
                const text = opt.text.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
                opt.style.display = text.includes(q) ? '' : 'none';
            });
        }
        </script>

        <div class="form-group">
            <label>Profil (Rôle)</label>
            <select name="role" class="form-control">
                <optgroup label="── Standard ──">
                    <option value="accueil"      {{ old('role', $user->role) == 'accueil'      ? 'selected' : '' }}>🖥 Accueil</option>
                    <option value="gestionnaire" {{ old('role', $user->role) == 'gestionnaire' ? 'selected' : '' }}>📋 Gestionnaire</option>
                    <option value="admin"        {{ old('role', $user->role) == 'admin'        ? 'selected' : '' }}>⚙️ Administrateur</option>
                </optgroup>
                <optgroup label="── Hiérarchie ──">
                    <option value="chef_service"     {{ old('role', $user->role) == 'chef_service'     ? 'selected' : '' }}>👔 Chef de Service</option>
                    <option value="chef_subdivision" {{ old('role', $user->role) == 'chef_subdivision' ? 'selected' : '' }}>🏢 Chef de Subdivision</option>
                    <option value="chef_section"     {{ old('role', $user->role) == 'chef_section'     ? 'selected' : '' }}>📁 Chef de Section</option>
                </optgroup>
            </select>
        </div>

        <div class="form-group">
            <label>Bureau d'ordre</label>
            <select name="bureau_ordre" class="form-control">
                <option value="">-- Sélectionner --</option>
                @foreach($destinations as $dest)
                    <option value="{{ $dest }}" {{ old('bureau_ordre', $user->bureau_ordre) == $dest ? 'selected' : '' }}>{{ $dest }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Forcer le retrait</label>
            <select name="forcer_retrait" class="form-control">
                <option value="0" {{ old('forcer_retrait', $user->forcer_retrait ? '1' : '0') == '0' ? 'selected' : '' }}>Non</option>
                <option value="1" {{ old('forcer_retrait', $user->forcer_retrait ? '1' : '0') == '1' ? 'selected' : '' }}>Oui</option>
            </select>
        </div>

        <div class="form-group">
            <label>2ème US <small style="font-weight:normal; color:#888;">(uniquement pour profil Accueil/Traitement)</small></label>
            <select name="deuxieme_us" class="form-control">
                <option value="">-- Sélectionner --</option>
                @foreach($destinations as $dest)
                    <option value="{{ $dest }}" {{ old('deuxieme_us', $user->deuxieme_us) == $dest ? 'selected' : '' }}>{{ $dest }}</option>
                @endforeach
            </select>
        </div>

        <div style="display:flex; gap:10px; margin-top:16px;">
            <button type="submit" class="btn-admin btn-warning-a">💾 Enregistrer</button>
            <a href="{{ route('admin.utilisateurs.index') }}" class="btn-admin btn-secondary-a">Annuler</a>
        </div>

        <p style="margin-top:12px; font-size:12px; color:#888;">
            NB : 2ème US est servi uniquement pour le profil Accueil/Traitement.
        </p>
    </form>
</div>
</div>
@endsection
