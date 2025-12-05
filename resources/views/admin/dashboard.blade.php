@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
    <div class="container mt-5">
        <h1 class="mb-4">Bienvenue sur le tableau de bord administrateur</h1>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Total dossiers</h5>
                        <p class="display-5 fw-bold text-primary">{{ $totalDemandes }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Dossiers ce mois</h5>
                        <p class="display-5 fw-bold text-success">{{ $demandesMois }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Utilisateurs inscrits</h5>
                        <p class="display-5 fw-bold text-info">{{ $totalUsers }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-8 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title mb-0">Évolution des dossiers par mois ({{ $anneeChoisie }})</h5>
                            <form method="GET" class="d-inline-block">
                                <label for="annee_graph" class="me-2">Année :</label>
                                <select name="annee_graph" id="annee_graph" class="form-select d-inline-block w-auto" onchange="this.form.submit()">
                                    @foreach($annees as $annee)
                                        <option value="{{ $annee }}" {{ $annee == $anneeChoisie ? 'selected' : '' }}>{{ $annee }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                        <canvas id="chartDemandes"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="card-title">Dossiers par type</h6>
                        <ul class="list-group list-group-flush">
                            @foreach($statsTypes as $type => $count)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $type }}
                                    <span class="badge bg-primary rounded-pill">{{ $count }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">Derniers utilisateurs inscrits</h6>
                        <ul class="list-group list-group-flush">
                            @foreach($derniersUsers as $user)
                                <li class="list-group-item">
                                    <strong>{{ $user->name ?? $user->nom }}</strong><br>
                                    <small>{{ $user->email }}</small><br>
                                    <span class="text-muted">Inscrit le {{ $user->created_at->format('d/m/Y') }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Derniers dossiers créés</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Sujet</th>
                                        <th>Type</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($derniersDemandes as $demande)
                                        <tr>
                                            <td>{{ $demande->sujet }}</td>
                                            <td>{{ $types[$demande->type] ?? $demande->type }}</td>
                                            <td>{{ \Carbon\Carbon::parse($demande->created_at)->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <a href="{{ route('admin.dossiers') }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-archive"></i> Gérer les dossiers
                </a>
            </div>
            <div class="col-md-6 mb-3">
                <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-people"></i> Gestion des utilisateurs
                </a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('chartDemandes').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [
                    'Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin',
                    'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'
                ],
                datasets: [{
                    label: 'Dossiers créés',
                    data: @json($demandesParMois),
                    backgroundColor: 'rgba(0, 87, 217, 0.5)',
                    borderColor: 'rgba(0, 87, 217, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        stepSize: 1
                    }
                }
            }
        });
    </script>
@endsection 