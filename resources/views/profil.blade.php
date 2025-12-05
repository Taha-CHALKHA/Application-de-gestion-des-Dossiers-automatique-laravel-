@extends('layouts.app')
@section('title', 'Mon Profil')
@section('content')
<style>
    body {
        background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
    }
    .profile-glass {
        background: rgba(255,255,255,0.85);
        box-shadow: 0 8px 32px 0 rgba(31,38,135,0.18);
        backdrop-filter: blur(8px);
        border-radius: 24px;
        border: 1px solid rgba(255,255,255,0.18);
        max-width: 420px;
        margin: 40px auto;
        padding: 2.5rem 2rem 2rem 2rem;
        position: relative;
    }
    .profile-avatar-3d {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1a73e8 60%, #00c6ff 100%);
        box-shadow: 0 6px 24px rgba(0,87,217,0.18), 0 1.5px 6px #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.7rem;
        font-weight: 700;
        color: #fff;
        margin: -70px auto 0 auto;
        border: 4px solid #fff;
        position: absolute;
        left: 0; right: 0;
        top: -45px;
    }
    .profile-title {
        margin-top: 60px;
        text-align: center;
        font-weight: 700;
        font-size: 1.5rem;
        color: #1a73e8;
    }
    .profile-email {
        text-align: center;
        color: #6c757d;
        margin-bottom: 1.5rem;
        font-size: 1.05rem;
    }
    .form-floating {
        position: relative;
        margin-bottom: 1.2rem;
    }
    .form-floating .icon {
        position: absolute;
        left: 1.1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #1a73e8;
        font-size: 1.1rem;
        pointer-events: none;
        z-index: 2;
    }
    .form-floating > .form-control {
        padding-left: 2.7rem;
    }
    .form-floating > label {
        left: 2.7rem;
        padding-left: 0.1rem;
    }
    .btn-premium {
        background: linear-gradient(90deg, #1a73e8, #00c6ff);
        color: #fff;
        border: none;
        border-radius: 18px;
        font-weight: 600;
        padding: 0.8rem 0;
        font-size: 1.1rem;
        box-shadow: 0 2px 12px rgba(0,87,217,0.08);
        transition: background 0.2s, transform 0.2s;
    }
    .btn-premium:hover {
        background: linear-gradient(90deg, #005bb5, #009ec3);
        transform: translateY(-2px);
    }
    .btn-danger {
        border-radius: 18px;
        font-weight: 600;
        padding: 0.8rem 0;
        font-size: 1.1rem;
        margin-top: 0.5rem;
    }
    @media (max-width: 600px) {
        .profile-glass { padding: 1.2rem 0.5rem; }
        .profile-avatar-3d { width: 70px; height: 70px; font-size: 2rem; top: -35px; }
        .profile-title { margin-top: 45px; font-size: 1.1rem; }
    }
</style>
<div class="profile-glass">
    <div class="profile-avatar-3d">
        {{ strtoupper(substr(Auth::user()->prenom ?? Auth::user()->name ?? 'U', 0, 1)) }}
    </div>
    <div class="profile-title">
        {{ Auth::user()->prenom ?? Auth::user()->name }} {{ Auth::user()->nom ?? '' }}
    </div>
    <div class="profile-email">
        {{ Auth::user()->email }}
    </div>
    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif
    <form method="POST" action="{{ route('profil.update') }}">
        @csrf
        <div class="form-floating">
            <span class="icon"><i class="bi bi-person"></i></span>
            <input type="text" name="name" class="form-control" id="floatingName" value="{{ Auth::user()->prenom ?? Auth::user()->name }} {{ Auth::user()->nom ?? '' }}" required>
            <label for="floatingName">Nom complet</label>
        </div>
        <div class="form-floating">
            <span class="icon"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control" id="floatingEmail" value="{{ Auth::user()->email }}" required>
            <label for="floatingEmail">Email</label>
        </div>
        <div class="form-floating">
            <span class="icon"><i class="bi bi-lock"></i></span>
            <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Nouveau mot de passe">
            <label for="floatingPassword">Nouveau mot de passe</label>
        </div>
        <div class="form-floating">
            <span class="icon"><i class="bi bi-lock-fill"></i></span>
            <input type="password" name="password_confirmation" class="form-control" id="floatingPasswordConfirm" placeholder="Confirmer le mot de passe">
            <label for="floatingPasswordConfirm">Confirmer le mot de passe</label>
        </div>
        <button type="submit" class="btn btn-premium w-100">Enregistrer</button>
    </form>
    <form method="POST" action="{{ route('profil.delete') }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.');">
        @csrf
        <button type="submit" class="btn btn-danger w-100">Supprimer mon compte</button>
    </form>
</div>
@endsection 