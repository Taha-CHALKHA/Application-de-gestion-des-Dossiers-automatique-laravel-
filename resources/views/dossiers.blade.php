@extends('layouts.app')
@section('title', 'Modèles Word')
@section('content')
@php
    $dossierId = request()->get('dossier_id');
    $isAdmin = request()->is('admin/*');
@endphp
<div class="container mt-4">
    <h2>Modèles Word disponibles</h2>
    <div class="mb-3">
        @if($dossierId && $isAdmin)
            <a href="{{ route('admin.dossiers.word', ['id' => $dossierId, 'filename' => 'all']) }}" class="btn btn-success">
                <i class="bi bi-download"></i> Générer & Télécharger tout
            </a>
        @elseif($dossierId)
            <a href="{{ route('mes.dossiers.word', ['id' => $dossierId, 'filename' => 'all']) }}" class="btn btn-success">
                <i class="bi bi-download"></i> Générer & Télécharger tout
            </a>
        @else
            <a href="#" class="btn btn-success disabled">
                <i class="bi bi-download"></i> Générer & Télécharger tout
            </a>
        @endif
    </div>
    <ul class="list-group mt-3">
        @forelse($files as $file)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                {{ basename($file) }}
                <div>
                    @if($dossierId && $isAdmin)
                        <a href="{{ route('admin.dossiers.word', ['id' => $dossierId, 'filename' => basename($file)]) }}" class="btn btn-primary btn-sm">Générer & Télécharger</a>
                        <a href="{{ route('admin.dossiers.word.view', ['id' => $dossierId, 'filename' => basename($file)]) }}" class="btn btn-outline-secondary btn-sm ms-1" target="_blank">Voir</a>
                    @elseif($dossierId)
                        <a href="{{ route('mes.dossiers.word', ['id' => $dossierId, 'filename' => basename($file)]) }}" class="btn btn-primary btn-sm">Générer & Télécharger</a>
                        <a href="{{ route('mes.dossiers.word.view', ['id' => $dossierId, 'filename' => basename($file)]) }}" class="btn btn-outline-secondary btn-sm ms-1" target="_blank">Voir</a>
                    @else
                        <a href="{{ route('dossiers.word.download', ['type' => $type, 'filename' => basename($file)]) }}" class="btn btn-primary btn-sm">Générer & Télécharger</a>
                    @endif
                </div>
            </li>
        @empty
            <li class="list-group-item">Aucun modèle disponible pour ce type.</li>
        @endforelse
    </ul>
    <a href="/home" class="btn btn-outline-secondary mt-3"><i class="bi bi-arrow-left"></i> Retour à l'accueil</a>
</div>
@endsection 