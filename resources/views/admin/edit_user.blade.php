@extends('layouts.app')
@section('title', 'Modifier utilisateur')
@section('content')
<div class="container mt-4">
    <h2>Modifier l'utilisateur</h2>
    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
        @csrf
        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" class="form-control" id="prenom" name="prenom" value="{{ old('prenom', $user->prenom ?? '') }}">
        </div>
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom', $user->nom ?? $user->name) }}">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('admin.users') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection 