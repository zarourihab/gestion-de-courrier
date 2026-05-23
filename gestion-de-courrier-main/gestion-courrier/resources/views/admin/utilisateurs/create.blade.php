@extends('admin.layout')

@section('title', 'Nouvel utilisateur')
@section('content')
<div class="page-title">➕ Ajouter un nouveau utilisateur</div>

<div style="display:flex; justify-content:center; align-items:flex-start;">
<div class="admin-card" style="width:600px;">

    <form method="POST" action="{{ route('admin.utilisateurs.store') }}">
        @csrf

        <div class="form-group">
            <label>Login (Email) *</label>
            <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                   value="{{ old('email') }}" placeholder="utilisateur@impots.ma">
            @if($errors->has('email'))
                <div class="invalid-feedback">{{ $errors->first('email') }}</div>
            @endif
        </div>

        <div class="form-group">
            <label>Mot de passe *</label>
            <input type="password" name="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                   placeholder="Minimum 6 caractères">
            @if($errors->has('password'))
                <div class="invalid-feedback">{{ $errors->first('password') }}</div>
            @endif
        </div>

        <div class="form-group">
            <label>Confirmer le mot de passe *</label>
            <input type="password" name="password_confirmation" class="form-control"
                   placeholder="Répéter le mot de passe">
        </div>

        <div class="form-group">
            <label>Nom & Prénom *</label>
            <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                   value="{{ old('name') }}" placeholder="Prénom NOM">
            @if($errors->has('name'))
                <div class="invalid-feedback">{{ $errors->first('name') }}</div>
            @endif
        </div>

        <div class="form-group">
            <label>Unité structurelle <small style="font-weight:normal; color:#0288D1;">(choisir selon le rôle)</small></label>
            <input type="text" id="unite-search" placeholder="🔍 Filtrer les unités..."
                   oninput="filterUniteOptions(this.value)"
                   class="form-control" style="margin-bottom:6px;">
            <select name="unite" id="unite-select" class="form-control" size="6">
                <option value="">-- Aucune unité --</option>
                @foreach($allUnites as $typeName => $unitList)
                    <optgroup label="{{ $typeName }}">
                        @foreach($unitList as $unit)
                            <option value="{{ $unit }}" {{ old('unite') == $unit ? 'selected' : '' }}>{{ $unit }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </div>
        <script>
        function filterUniteOptions(query) {
            const q = query.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
            const select = document.getElementById('unite-select');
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
                    <option value="accueil"      {{ old('role') == 'accueil'      ? 'selected' : '' }}>🖥 Accueil</option>
                    <option value="gestionnaire" {{ old('role') == 'gestionnaire' ? 'selected' : '' }}>📋 Gestionnaire</option>
                    <option value="admin"        {{ old('role') == 'admin'        ? 'selected' : '' }}>⚙️ Administrateur</option>
                </optgroup>
                <optgroup label="── Hiérarchie ──">
                    <option value="chef_service"     {{ old('role') == 'chef_service'     ? 'selected' : '' }}>👔 Chef de Service</option>
                    <option value="chef_subdivision" {{ old('role') == 'chef_subdivision' ? 'selected' : '' }}>🏢 Chef de Subdivision</option>
                    <option value="chef_section"     {{ old('role') == 'chef_section'     ? 'selected' : '' }}>📁 Chef de Section</option>
                </optgroup>
            </select>
        </div>

        <div class="form-group">
            <label>Bureau d'ordre</label>
            <select name="bureau_ordre" class="form-control">
                <option value="">-- Sélectionner --</option>
                @foreach($destinations as $dest)
                    <option value="{{ $dest }}" {{ old('bureau_ordre') == $dest ? 'selected' : '' }}>{{ $dest }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Forcer le retrait</label>
            <select name="forcer_retrait" class="form-control">
                <option value="0" {{ old('forcer_retrait', '0') == '0' ? 'selected' : '' }}>Non</option>
                <option value="1" {{ old('forcer_retrait') == '1' ? 'selected' : '' }}>Oui</option>
            </select>
        </div>

        <div class="form-group">
            <label>2ème US <small style="font-weight:normal; color:#888;">(uniquement pour profil Accueil/Traitement)</small></label>
            <select name="deuxieme_us" class="form-control">
                <option value="">-- Sélectionner --</option>
                @foreach($destinations as $dest)
                    <option value="{{ $dest }}" {{ old('deuxieme_us') == $dest ? 'selected' : '' }}>{{ $dest }}</option>
                @endforeach
            </select>
        </div>

        <div style="display:flex; gap:10px; margin-top:16px;">
            <button type="submit" class="btn-admin btn-success-a">✅ Ajouter utilisateur</button>
            <button type="reset" class="btn-admin btn-secondary-a">Rétablir</button>
            <a href="{{ route('admin.utilisateurs.index') }}" class="btn-admin btn-secondary-a">Annuler</a>
        </div>

        <p style="margin-top:12px; font-size:12px; color:#888;">
            NB : 2ème US est servi uniquement pour le profil Accueil/Traitement.
        </p>
    </form>
</div>
</div>
@endsection
