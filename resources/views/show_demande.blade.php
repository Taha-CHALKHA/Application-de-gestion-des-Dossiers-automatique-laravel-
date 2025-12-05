@extends('layouts.app')
@section('title', 'Aperçu du dossier')
@section('content')
<div class="container mt-4" id="printable-area">
    <h2 class="mb-4">Aperçu du dossier</h2>
    <div class="card p-4 mb-3">
        <dl class="row">
            <dt class="col-sm-3">Sujet</dt>
            <dd class="col-sm-9">{{ $demande->sujet }}</dd>
            <dt class="col-sm-3">Province</dt>
            <dd class="col-sm-9">{{ $province ? $province->nom : $demande->province_id }}</dd>
            <dt class="col-sm-3">Bachaouite</dt>
            <dd class="col-sm-9">{{ $demande->bachaouite }}</dd>
            <dt class="col-sm-3">Commune</dt>
            <dd class="col-sm-9">{{ $demande->commune }}</dd>
            <dt class="col-sm-3">Type</dt>
            <dd class="col-sm-9">
                @if($demande->type == 'boxe1') Titré
                @elseif($demande->type == 'boxe2') Non titré
                @elseif($demande->type == 'boxe3') Mixte
                @else {{ $demande->type }} @endif
            </dd>
            <dt class="col-sm-3">Date de création</dt>
            <dd class="col-sm-9">{{ $demande->created_at }}</dd>
            @isset($user)
                <dt class="col-sm-3">Utilisateur</dt>
                <dd class="col-sm-9">{{ $user->prenom ?? $user->name }} {{ $user->nom ?? '' }}</dd>
            @endisset
        </dl>
    </div>
    <div class="mb-3">
        <button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer"></i> Imprimer</button>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Retour</a>
    </div>
</div>
<style>
@media print {
    body * { visibility: hidden; }
    #printable-area, #printable-area * { visibility: visible; }
    #printable-area { position: absolute; left: 0; top: 0; width: 100%; }
    .btn, a.btn { display: none !important; }
}
</style>
@endsection 