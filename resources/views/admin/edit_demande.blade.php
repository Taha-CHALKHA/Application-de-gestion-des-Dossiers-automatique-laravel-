@extends('layouts.app')
@section('title', 'Modifier la demande')
@section('content')
<div class="container mt-4">
    <h2>Modifier la demande (admin)</h2>
    <form method="POST" action="{{ route('admin.dossiers.update', $demande->id) }}">
        @csrf
        <div class="mb-3">
            <label>Sujet</label>
            <input type="text" name="sujet" class="form-control" value="{{ $demande->sujet }}" required>
        </div>
        <div class="mb-3">
            <label>Province</label>
            <select name="province_id" class="form-select" required>
                @foreach($provinces as $province)
                    <option value="{{ $province->id }}" @if($demande->province_id == $province->id) selected @endif>{{ $province->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Bachaouite</label>
            <input type="text" name="bachaouite" class="form-control" value="{{ $demande->bachaouite }}" required>
        </div>
        <div class="mb-3">
            <label>Commune</label>
            <input type="text" name="commune" class="form-control" value="{{ $demande->commune }}" required>
        </div>
        <div class="mb-3">
            <label>Type</label>
            <select name="type" class="form-select" required>
                <option value="boxe1" @if($demande->type == 'boxe1') selected @endif>Titré</option>
                <option value="boxe2" @if($demande->type == 'boxe2') selected @endif>Non Titré</option>
                <option value="boxe3" @if($demande->type == 'boxe3') selected @endif>Mixte</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="{{ route('admin.dossiers') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection 