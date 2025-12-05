@extends('layouts.app')
@section('title', 'Propriétés du dossier')
@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Propriétés du dossier</h2>
        <a href="{{ route('mes.dossiers') }}" class="btn btn-secondary">Retour aux dossiers</a>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5>Informations du dossier</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Sujet :</strong> {{ $demande->sujet }}</p>
                    <p><strong>Province :</strong> {{ $province ? $province->nom : $demande->province_id }}</p>
                    <p><strong>Bachaouite :</strong> {{ $demande->bachaouite }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Commune :</strong> {{ $demande->commune }}</p>
                    <p><strong>Type :</strong> 
                        @if($demande->type == 'boxe1') Titré
                        @elseif($demande->type == 'boxe2') Non titré
                        @elseif($demande->type == 'boxe3') Mixte
                        @else {{ $demande->type }} @endif
                    </p>
                    <p><strong>N° BO :</strong> {{ $demande->numero_bo }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($proprietes->count() > 0)
        <div class="card">
            <div class="card-header">
                <h5>Liste des propriétés ({{ $proprietes->count() }} propriétés)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>N° Parcelle</th>
                                <th>Type de propriété</th>
                                <th>Nom du propriétaire</th>
                                <th>Adresse</th>
                                <th>Superficie</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($proprietes as $propriete)
                                <tr>
                                    <td>{{ $propriete->numero_parcelle }}</td>
                                    <td>{{ $propriete->type_propriete }}</td>
                                    <td>{{ $propriete->nom_proprietaire }}</td>
                                    <td>{{ $propriete->adresse_proprietaire }}</td>
                                    <td>
                                        @if($propriete->superficie_hectare > 0)
                                            {{ $propriete->superficie_hectare }} ha
                                        @endif
                                        @if($propriete->superficie_are > 0)
                                            {{ $propriete->superficie_are }} a
                                        @endif
                                        @if($propriete->superficie_centiare > 0)
                                            {{ $propriete->superficie_centiare }} ca
                                        @endif
                                    </td>
                                    <td>{{ $propriete->notes ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i>
            Aucune propriété n'a été importée pour ce dossier.
        </div>
    @endif
</div>
@endsection 