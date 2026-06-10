@extends('layouts.app')

@section('content')

<div class="page-title">
    🏠 {{ Auth::user()->name }}
    <span style="font-size:13px; font-weight:normal; color:#0288D1; background:#E1F5FE;
                 padding:2px 10px; border-radius:10px; margin-left:8px;">
        {{ $roleIcon }} {{ $roleLabel }}
    </span>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

{{-- STATISTIQUES --}}
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:28px;">

    <div style="background:white; border-radius:8px; padding:22px; text-align:center;
                box-shadow:0 2px 8px rgba(2,136,209,0.12); border-top:4px solid #0288D1;">
        <div style="font-size:30px; margin-bottom:6px;">📨</div>
        <div style="font-size:38px; font-weight:bold; color:#0288D1; line-height:1;">{{ $stats['total'] }}</div>
        <div style="font-size:13px; color:#666; font-weight:600; margin-top:6px;">Total reçus</div>
    </div>

    <div style="background:white; border-radius:8px; padding:22px; text-align:center;
                box-shadow:0 2px 8px rgba(2,136,209,0.12); border-top:4px solid #F97316;">
        <div style="font-size:30px; margin-bottom:6px;">⏳</div>
        <div style="font-size:38px; font-weight:bold; color:#F97316; line-height:1;">{{ $stats['attente'] }}</div>
        <div style="font-size:13px; color:#666; font-weight:600; margin-top:6px;">En attente</div>
    </div>

    <div style="background:white; border-radius:8px; padding:22px; text-align:center;
                box-shadow:0 2px 8px rgba(2,136,209,0.12); border-top:4px solid #28a745;">
        <div style="font-size:30px; margin-bottom:6px;">✅</div>
        <div style="font-size:38px; font-weight:bold; color:#28a745; line-height:1;">{{ $stats['traite'] }}</div>
        <div style="font-size:13px; color:#666; font-weight:600; margin-top:6px;">Traités</div>
    </div>

    <div style="background:white; border-radius:8px; padding:22px; text-align:center;
                box-shadow:0 2px 8px rgba(2,136,209,0.12); border-top:4px solid #dc3545;">
        <div style="font-size:30px; margin-bottom:6px;">❌</div>
        <div style="font-size:38px; font-weight:bold; color:#dc3545; line-height:1;">{{ $stats['rejete'] }}</div>
        <div style="font-size:13px; color:#666; font-weight:600; margin-top:6px;">Rejetés</div>
    </div>

</div>

{{-- ACCÈS RAPIDES --}}
<div class="card">
    <h3 style="font-size:15px; color:#0277BD; margin-bottom:16px; padding-bottom:8px; border-bottom:2px solid #E1F5FE;">
        ⚡ Accès rapides
    </h3>
    <div style="display:flex; gap:14px; flex-wrap:wrap;">
        <a href="{{ route('courriers.arrive') }}"
           style="display:flex; flex-direction:column; align-items:center; padding:18px 28px;
                  background:#E3F2FD; border:1px solid #90CAF9; border-radius:8px;
                  text-decoration:none; color:#0277BD; font-weight:700; font-size:13px; gap:8px;
                  transition:all .15s;">
            <span style="font-size:26px;">📨</span>
            Courriers arrivés
            @if($stats['attente'] > 0)
                <span style="background:#F97316; color:white; font-size:11px; padding:2px 8px; border-radius:10px;">
                    {{ $stats['attente'] }} en attente
                </span>
            @endif
        </a>

        <a href="{{ route('reaffectation.index') }}"
           style="display:flex; flex-direction:column; align-items:center; padding:18px 28px;
                  background:#FFF3E0; border:1px solid #FFCC80; border-radius:8px;
                  text-decoration:none; color:#E65100; font-weight:700; font-size:13px; gap:8px;
                  transition:all .15s;">
            <span style="font-size:26px;">🔄</span>
            Réaffectation
        </a>

        <a href="{{ route('traitement.index') }}"
           style="display:flex; flex-direction:column; align-items:center; padding:18px 28px;
                  background:#E8F5E9; border:1px solid #A5D6A7; border-radius:8px;
                  text-decoration:none; color:#2E7D32; font-weight:700; font-size:13px; gap:8px;
                  transition:all .15s;">
            <span style="font-size:26px;">📋</span>
            Traitement
        </a>

        <a href="{{ route('suivi.index') }}"
           style="display:flex; flex-direction:column; align-items:center; padding:18px 28px;
                  background:#F3E5F5; border:1px solid #CE93D8; border-radius:8px;
                  text-decoration:none; color:#7B1FA2; font-weight:700; font-size:13px; gap:8px;
                  transition:all .15s;">
            <span style="font-size:26px;">🔍</span>
            Suivi courrier
        </a>

        <a href="{{ route('export.chef') }}"
           style="display:flex; flex-direction:column; align-items:center; padding:18px 28px;
                  background:#F1F8E9; border:1px solid #AED581; border-radius:8px;
                  text-decoration:none; color:#33691E; font-weight:700; font-size:13px; gap:8px;
                  transition:all .15s;">
            <span style="font-size:26px;">📊</span>
            Export Excel
        </a>
    </div>
</div>

@if($unite)
<div style="margin-top:8px; padding:10px 16px; background:#E1F5FE; border-left:3px solid #0288D1; border-radius:4px; font-size:13px; color:#0277BD;">
    📍 Unité : <strong>{{ $unite }}</strong>
</div>
@endif

@endsection
