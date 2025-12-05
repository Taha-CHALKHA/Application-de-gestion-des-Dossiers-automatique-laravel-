@extends('layouts.app')
@section('title', 'Détail utilisateur')
@section('content')
<div class="container mt-4">
    <h2>Détail de l'utilisateur</h2>
    <ul class="list-group">
        <li class="list-group-item"><strong>Nom :</strong> {{ ($user->prenom ?? '') . ' ' . ($user->nom ?? $user->name) }}</li>
        <li class="list-group-item"><strong>Email :</strong> {{ $user->email }}</li>
        <li class="list-group-item"><strong>Date d'inscription :</strong> {{ $user->created_at->format('d/m/Y') }}</li>
        <li class="list-group-item"><strong>Rôle :</strong> @if($user->is_admin ?? false) <span class="badge bg-success">Admin</span> @else <span class="badge bg-secondary">Utilisateur</span> @endif</li>
    </ul>
    <a href="{{ route('admin.users') }}" class="btn btn-secondary mt-3">Retour</a>
</div>
@endsection 