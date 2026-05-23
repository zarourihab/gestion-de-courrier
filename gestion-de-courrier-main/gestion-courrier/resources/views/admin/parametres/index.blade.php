@extends('admin.layout')

@php
$labels = [
    'type_courrier'  => ['icon' => '📋', 'titre' => 'Types de courrier',   'route' => 'admin.types-courrier'],
    'motif_rejet'    => ['icon' => '❌', 'titre' => 'Motifs de rejet',      'route' => 'admin.motifs-rejet'],
    'document_livre' => ['icon' => '📄', 'titre' => 'Documents livrés',     'route' => 'admin.documents'],
    'remarque'       => ['icon' => '📝', 'titre' => 'Remarques',             'route' => 'admin.remarques'],
    'objet'          => ['icon' => '🎯', 'titre' => 'Objets courrier',       'route' => 'admin.objets'],
];
$info = $labels[$type] ?? ['icon' => '⚙️', 'titre' => ucfirst($type), 'route' => ''];
@endphp

@section('title', $info['titre'])
@section('page-title', $info['icon'] . ' ' . $info['titre'])
@section('breadcrumb', 'Paramètres › ' . $info['titre'])

@section('content')
<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; align-items:start;">

    <!-- ── Liste actuelle ───────────────────────────── -->
    <div class="admin-card">
        <h3>{{ $info['icon'] }} Valeurs actuelles ({{ $items->count() }})</h3>

        @if($items->count())
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Valeur</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @foreach($items as $item)
            <tr>
                <td style="color:#90CAF9; width:40px;">{{ $item->ordre }}</td>
                <td>
                    <!-- Inline edit form -->
                    <form method="POST" action="{{ route('admin.parametres.update', [$type, $item->id]) }}"
                          style="display:flex; gap:6px; align-items:center;">
                        @csrf @method('PUT')
                        <input type="text" name="valeur" value="{{ $item->valeur }}"
                               class="form-control" style="flex:1; padding:4px 8px;">
                        <button type="submit" class="btn-admin btn-warning-a" title="Sauvegarder">💾</button>
                    </form>
                </td>
                <td style="white-space:nowrap; width:70px;">
                    <form method="POST" action="{{ route('admin.parametres.destroy', [$type, $item->id]) }}"
                          onsubmit="return confirm('Supprimer cette valeur ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-admin btn-danger-a" title="Supprimer">🗑️</button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
        @else
        <p style="color:#888; padding:10px 0;">Aucune valeur définie.</p>
        @endif
    </div>

    <!-- ── Ajouter une valeur ────────────────────────── -->
    <div class="admin-card">
        <h3>➕ Ajouter une valeur</h3>
        <form method="POST" action="{{ route('admin.parametres.store', $type) }}">
            @csrf
            <div class="form-group">
                <label>Nouvelle valeur *</label>
                <input type="text" name="valeur" class="form-control {{ $errors->has('valeur') ? 'is-invalid' : '' }}"
                       value="{{ old('valeur') }}" placeholder="Saisir la valeur...">
                @if($errors->has('valeur'))
                    <div class="invalid-feedback">{{ $errors->first('valeur') }}</div>
                @endif
            </div>
            <button type="submit" class="btn-admin btn-success-a">✅ Ajouter</button>
        </form>

        <div style="margin-top:20px; padding-top:16px; border-top:1px solid #E1F5FE;">
            <p style="font-size:12px; color:#888; line-height:1.6;">
                <strong>ℹ️ Info :</strong> Les valeurs ajoutées ici apparaîtront automatiquement
                dans les formulaires de l'application.
            </p>
        </div>
    </div>
</div>

<!-- Navigation rapide entre paramètres -->
<div class="admin-card" style="margin-top:0;">
    <h3>🔗 Navigation rapide</h3>
    <div style="display:flex; flex-wrap:wrap; gap:8px;">
        <a href="{{ route('admin.types-courrier') }}" class="btn-admin {{ $type=='type_courrier'  ? 'btn-primary-a'   : 'btn-secondary-a' }}">📋 Types courrier</a>
        <a href="{{ route('admin.motifs-rejet') }}"  class="btn-admin {{ $type=='motif_rejet'    ? 'btn-danger-a'    : 'btn-secondary-a' }}">❌ Motifs rejet</a>
        <a href="{{ route('admin.documents') }}"     class="btn-admin {{ $type=='document_livre' ? 'btn-success-a'   : 'btn-secondary-a' }}">📄 Documents</a>
        <a href="{{ route('admin.remarques') }}"     class="btn-admin {{ $type=='remarque'       ? 'btn-warning-a'   : 'btn-secondary-a' }}">📝 Remarques</a>
        <a href="{{ route('admin.objets') }}"        class="btn-admin {{ $type=='objet'          ? 'btn-primary-a'   : 'btn-secondary-a' }}">🎯 Objets</a>
    </div>
</div>
@endsection
