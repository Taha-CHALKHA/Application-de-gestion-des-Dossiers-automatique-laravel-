@extends('layouts.app')
@section('title', 'Accueil')
@section('content')

<!-- Fonts & Styles -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');

    body {
        font-family: 'Inter', sans-serif;
        background: #f2f6fc;
    }
    .card {
        border: none;
        border-radius: 20px;
        background: white;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        padding: 2rem;
        transition: all 0.3s ease;
    }
    .card:hover {
        transform: translateY(-3px);
    }
    h1 {
        font-weight: 600;
        color: #333;
        font-size: 2rem;
    }
    label {
        font-weight: 600;
    }
    .btn-primary {
        background-color: #1a73e8;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        padding: 14px;
        transition: background-color 0.3s;
    }
    .btn-primary:hover {
        background-color: #0f5dc0;
    }
    .form-control, .form-select {
        border-radius: 12px;
        padding: 10px;
    }
    .form-check-label {
        margin-left: 4px;
    }
    .icon-top {
        width: 80px;
        margin-bottom: 20px;
    }
    hr {
        margin: 30px 0;
        border-color: #ddd;
    }
</style>

<!-- 🔹 FORMULAIRE -->
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card text-start">
            <div class="text-center">
                <h1 class="mb-3">
                    Bienvenue,
                    @auth
                        {{ Auth::user()->prenom ?? Auth::user()->name }} {{ Auth::user()->nom ?? '' }} !
                    @else
                        invité !
                    @endauth
                </h1>
            </div>
            <hr>
            <form method="POST" action="/demande" enctype="multipart/form-data">
                {{ csrf_field() }}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="mb-3">
                    <label>Sujet الموضوع :</label>
                    <input type="text" name="sujet" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Province عمالة :</label>
                    <select name="province_id" class="form-select" required>
                        <option value="">Sélectionner une province</option>
                        @if(isset($provinces) && count($provinces) > 0)
                            @foreach($provinces as $province)
                                <option value="{{ $province->id }}">{{ $province->nom }}</option>
                            @endforeach
                        @else
                            <option value="">Aucune province disponible</option>
                        @endif
                    </select>
                </div>
                <div class="mb-3">
                    <label>Bachaouite باشوية :</label>
                    <input type="text" name="bachaouite" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Commune جماعة :</label>
                    <input type="text" name="commune" class="form-control" required placeholder="Entrer la commune">
                </div>
                <div class="mb-3">
                    <label>Type النوع :</label><br>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="type" value="boxe1" id="boxe1">
                        <label class="form-check-label" for="boxe1">Titré محفظة</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="type" value="boxe2" id="boxe2">
                        <label class="form-check-label" for="boxe2">Non Titré غير محفظة</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="type" value="boxe3" id="boxe3">
                        <label class="form-check-label" for="boxe3">Mixte محفظة و غير محفظة</label>
                    </div>
                </div>
                <div class="mb-3">
                    <label>N° BO et date de sortie :</label>
                    <select name="numero_bo" class="form-select" required>
                        <?php
                        $startNo = 5878;
                        $startDate = new DateTime('2025-06-25');
                        $endDate = new DateTime('2050-12-31');
                        $no = $startNo;
                        $date = clone $startDate;
                        while ($date <= $endDate) {
                            $val = $no . '|' . $date->format('Y-m-d');
                            $aff = $no . ' - ' . $date->format('d/m/Y');
                            echo '<option value="' . $val . '">' . $aff . '</option>';
                            $date->modify('+7 days');
                            $no++;
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-4">
                    <label>Fichier Word (Liste des propriétés) :</label>
                    <input type="file" name="word_file" class="form-control" accept=".doc,.docx" >
                    <small class="form-text text-muted">Le fichier Word doit contenir un tableau avec les propriétés (numéro de parcelle, type, propriétaire, adresse, superficie, notes)</small>
                </div>
                <button type="submit" class="btn btn-primary w-100">Envoyer</button>
            </form>
        </div>
    </div>
</div>

@endsection
