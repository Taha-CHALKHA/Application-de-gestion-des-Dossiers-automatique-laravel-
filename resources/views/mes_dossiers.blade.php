@extends('layouts.app')
@section('title', 'Mes dossiers')
@section('content')
<div class="container mt-4">
    <h2>Mes dossiers</h2>
    <!-- Formulaire de filtre -->
    <form method="GET" class="row g-3 align-items-center mb-3">
        <div class="col-auto">
            <label for="periode" class="col-form-label">Filtrer par&nbsp;:</label>
        </div>
        <div class="col-auto">
            <select name="periode" id="periode" class="form-select" onchange="document.getElementById('annee_precise').style.display = this.value === 'annee_precise' ? 'inline-block' : 'none';">
                <option value="">Toutes les périodes</option>
                <option value="jour" {{ request('periode') == 'jour' ? 'selected' : '' }}>Aujourd'hui</option>
                <option value="semaine" {{ request('periode') == 'semaine' ? 'selected' : '' }}>Cette semaine</option>
                <option value="mois" {{ request('periode') == 'mois' ? 'selected' : '' }}>Ce mois</option>
                <option value="annee" {{ request('periode') == 'annee' ? 'selected' : '' }}>Cette année</option>
                <option value="annee_precise" {{ request('periode') == 'annee_precise' ? 'selected' : '' }}>Année précise</option>
            </select>
        </div>
        <div class="col-auto">
            <select name="province_id" id="province_id" class="form-select">
                <option value="">Toutes les provinces</option>
                @foreach(\App\Province::all() as $province)
                    <option value="{{ $province->id }}" {{ request('province_id') == $province->id ? 'selected' : '' }}>{{ $province->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto" id="annee_precise" style="display:{{ request('periode') == 'annee_precise' ? 'inline-block' : 'none' }};">
            <select name="annee" class="form-select">
                @for($y = date('Y'); $y >= 2019; $y--)
                    <option value="{{ $y }}" {{ request('annee') == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Filtrer</button>
        </div>
    </form>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($demandes->isEmpty())
        <div class="alert alert-info">Aucun dossier trouvé pour cette période.</div>
    @else
    <table class="table table-bordered table-striped mt-3">
        <thead>
            <tr>
                <th>Sujet</th>
                <th>Province</th>
                <th>Bachaouite</th>
                <th>Commune</th>
                <th>Type</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @foreach($demandes as $demande)
            <tr>
                <td>{{ $demande->sujet }}</td>
                <td>{{ optional(\App\Province::find($demande->province_id))->nom ?? $demande->province_id }}</td>
                <td>{{ $demande->bachaouite }}</td>
                <td>{{ $demande->commune }}</td>
                <td>
                    @if($demande->type == 'boxe1') Titre
                    @elseif($demande->type == 'boxe2') Non titre
                    @elseif($demande->type == 'boxe3') Mixte
                    @else {{ $demande->type }} @endif
                </td>
                <td>{{ $demande->created_at }}</td>
                <td>
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <a href="{{ route('mes.dossiers.edit', $demande->id) }}" class="btn btn-primary btn-sm">Modifier</a>
                        <form action="{{ route('mes.dossiers.delete', $demande->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer ce dossier ?')">Supprimer</button>
                        </form>
                        <a href="{{ route('mes.dossiers.word', ['id' => $demande->id, 'filename' => 'all']) }}" class="btn btn-success btn-sm">Télécharger Word</a>
                        <a href="{{ route('dossiers.word', ['type' => $demande->type, 'dossier_id' => $demande->id]) }}" class="btn btn-info btn-sm">Voir les fichiers Word</a>
                        <a href="{{ route('mes.dossiers.proprietes', $demande->id) }}" class="btn btn-warning btn-sm">Voir les propriétés</a>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $demandes->links() }}
    @endif
</div>
@endsection 

<style>
.d-flex.gap-2 > * { margin-right: 0.5rem; margin-bottom: 0.3rem; }
.d-flex.gap-2 > *:last-child { margin-right: 0; }
</style> 