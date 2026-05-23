@extends('admin.layout')

@section('title', 'Modifier courrier')

@section('content')

<div class="page-title">✏️ Modifier le courrier N° {{ $courrier->numero_ordre }}/{{ $courrier->annee }}</div>

<a href="{{ route('admin.courriers.index') }}" class="btn-admin btn-secondary-a" style="margin-bottom:18px; display:inline-block;">
    ← Retour à la liste
</a>

<div class="admin-card">
    <h3>Informations du courrier</h3>

    <form method="POST" action="{{ route('admin.courriers.update', $courrier->id) }}">
        @csrf
        @method('PUT')

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">

            {{-- Colonne 1 --}}
            <div>
                <div class="form-group">
                    <label>Nom & Prénom *</label>
                    <input type="text" name="nom_prenom" value="{{ old('nom_prenom', $courrier->nom_prenom) }}"
                           class="form-control {{ $errors->has('nom_prenom') ? 'is-invalid' : '' }}" required>
                    @error('nom_prenom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label>CIN</label>
                    <input type="text" name="cin" value="{{ old('cin', $courrier->cin) }}" class="form-control">
                </div>

                <div class="form-group">
                    <label>Adresse</label>
                    <input type="text" name="adresse" value="{{ old('adresse', $courrier->adresse) }}" class="form-control">
                </div>

                <div class="form-group">
                    <label>Ville</label>
                    <input type="text" name="ville" value="{{ old('ville', $courrier->ville) }}" class="form-control">
                </div>

                <div class="form-group">
                    <label>Type de courrier</label>
                    <select name="type_courrier" class="form-control">
                        <option value="">— Choisir —</option>
                        @foreach($types as $t)
                            <option value="{{ $t->valeur }}" {{ old('type_courrier', $courrier->type_courrier) == $t->valeur ? 'selected' : '' }}>
                                {{ $t->valeur }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Objet</label>
                    <select name="objet" class="form-control">
                        <option value="">— Choisir —</option>
                        @foreach($objets as $o)
                            <option value="{{ $o->valeur }}" {{ old('objet', $courrier->objet) == $o->valeur ? 'selected' : '' }}>
                                {{ $o->valeur }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Colonne 2 --}}
            <div>
                <div class="form-group">
                    <label>Statut</label>
                    <select name="status" class="form-control">
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" {{ old('status', $courrier->status) == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Rôle assigné</label>
                    <select name="assigned_role" class="form-control">
                        <option value="">— Aucun —</option>
                        <option value="chef_service"     {{ old('assigned_role', $courrier->assigned_role) == 'chef_service'     ? 'selected' : '' }}>Chef de Service</option>
                        <option value="chef_subdivision" {{ old('assigned_role', $courrier->assigned_role) == 'chef_subdivision' ? 'selected' : '' }}>Chef de Subdivision</option>
                        <option value="chef_section"     {{ old('assigned_role', $courrier->assigned_role) == 'chef_section'     ? 'selected' : '' }}>Chef de Section</option>
                        <option value="gestionnaire"     {{ old('assigned_role', $courrier->assigned_role) == 'gestionnaire'     ? 'selected' : '' }}>Gestionnaire</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Unité assignée</label>
                    <input type="text" name="assigned_unit" value="{{ old('assigned_unit', $courrier->assigned_unit) }}" class="form-control" placeholder="Ex: Subdivision Gueliz">
                </div>

                <div class="form-group">
                    <label>Destination</label>
                    <input type="text" name="destination" value="{{ old('destination', $courrier->destination) }}" class="form-control">
                </div>

                <div class="form-group">
                    <label>Remarque</label>
                    <select name="remarque" class="form-control">
                        <option value="">— Choisir —</option>
                        @foreach($remarques as $r)
                            <option value="{{ $r->valeur }}" {{ old('remarque', $courrier->remarque) == $r->valeur ? 'selected' : '' }}>
                                {{ $r->valeur }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Infos lecture seule --}}
                <div style="background:#F0F9FF; border:1px solid #B3E5FC; border-radius:4px; padding:12px; font-size:12px; color:#555;">
                    <div><strong>N° Ordre :</strong> {{ $courrier->numero_ordre }}</div>
                    <div><strong>Année :</strong> {{ $courrier->annee }}</div>
                    <div><strong>Date réception :</strong> {{ $courrier->date_reception ? $courrier->date_reception->format('d/m/Y') : '—' }}</div>
                    <div><strong>Identifiant :</strong> {{ $courrier->identifiant ?? '—' }}</div>
                </div>
            </div>

        </div>

        <div style="margin-top:20px; padding-top:16px; border-top:1px solid #E1F5FE; display:flex; gap:10px;">
            <button type="submit" class="btn-admin btn-success-a" style="padding:8px 28px; font-size:14px;">
                💾 Enregistrer les modifications
            </button>
            <a href="{{ route('admin.courriers.index') }}" class="btn-admin btn-secondary-a" style="padding:8px 20px; font-size:14px;">
                Annuler
            </a>
        </div>
    </form>
</div>

{{-- Réinitialiser le statut --}}
<div class="admin-card" style="border-left:3px solid #dc3545;">
    <h3 style="color:#dc3545;">⚠️ Zone dangereuse</h3>
    <p style="font-size:13px; color:#666; margin-bottom:14px;">
        Réinitialiser le statut du courrier à <strong>En attente</strong> et effacer l'affectation.
    </p>
    <form method="POST" action="{{ route('admin.courriers.reset', $courrier->id) }}" onsubmit="return confirm('Confirmer la réinitialisation du statut ?')">
        @csrf
        <button type="submit" class="btn-admin btn-danger-a">🔄 Réinitialiser le statut</button>
    </form>
</div>

@endsection
