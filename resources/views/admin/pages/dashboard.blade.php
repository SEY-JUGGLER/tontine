@extends('admin.app')

@section('titre')
Tableau de Bord
@endsection

@section('contenue')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
    <span class="text-muted">Annee {{ date('Y') }}</span>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="text-primary mb-2">
                    <i class="bi bi-people-fill fs-1"></i>
                </div>
                <h3 class="mb-0">{{ $stats['totalMembres'] }}</h3>
                <p class="text-muted mb-0">Membres</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="text-success mb-2">
                    <i class="bi bi-collection-fill fs-1"></i>
                </div>
                <h3 class="mb-0">{{ $stats['totalTontines'] }}</h3>
                <p class="text-muted mb-0">Tontines</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="text-warning mb-2">
                    <i class="bi bi-credit-card-fill fs-1"></i>
                </div>
                <h3 class="mb-0">{{ $stats['totalCotisations'] }}</h3>
                <p class="text-muted mb-0">Cotisations</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="text-info mb-2">
                    <i class="bi bi-currency-dollar fs-1"></i>
                </div>
                <h3 class="mb-0">{{ number_format($stats['montantTotal'], 0, ',', ' ') }}</h3>
                <p class="text-muted mb-0">Montant Total (FCFA)</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="text-secondary mb-2">
                    <i class="bi bi-calendar-event-fill fs-1"></i>
                </div>
                <h3 class="mb-0">{{ $stats['totalTours'] }}</h3>
                <p class="text-muted mb-0">Tours</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="text-danger mb-2">
                    <i class="bi bi-person-badge-fill fs-1"></i>
                </div>
                <h3 class="mb-0">{{ $stats['totalOrganisateurs'] }}</h3>
                <p class="text-muted mb-0">Organisateurs</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="text-dark mb-2">
                    <i class="bi bi-graph-up-arrow fs-1"></i>
                </div>
                <h3 class="mb-0">{{ $stats['totalTontines'] > 0 ? number_format($stats['montantTotal'] / $stats['totalTontines'], 0, ',', ' ') : 0 }}</h3>
                <p class="text-muted mb-0">Moyenne/Tontine</p>
            </div>
        </div>
    </div>
</div>

@if($stats['totalCotisations'] > 0)
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Cotisations par mois</h5>
            </div>
            <div class="card-body">
                <canvas id="cotisationsChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Repartition Tontines</h5>
            </div>
            <div class="card-body">
                @if($tontines->count() > 0)
                <canvas id="tontinesChart" style="max-height: 300px;"></canvas>
                @else
                <div class="text-center text-muted py-5">
                    <i class="bi bi-pie-chart fs-1"></i>
                    <p class="mt-2 mb-0">Aucune donnee</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Cotisations recentes</h5>
        <a href="{{ route('admin.cotisations.index') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
    </div>
    <div class="card-body p-0">
        @if($recentCotisations->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="border-0">Membre</th>
                        <th class="border-0">Tontine</th>
                        <th class="border-0">Montant</th>
                        <th class="border-0">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentCotisations as $cotisation)
                    <tr>
                        <td>{{ $cotisation->membre->nom ?? 'N/A' }}</td>
                        <td>{{ $cotisation->tontine->nom ?? 'N/A' }}</td>
                        <td>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                        <td>{{ $cotisation->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center text-muted py-5">
            <i class="bi bi-inbox fs-1"></i>
            <h5 class="mt-3">Aucune cotisation</h5>
            <p>Les cotisations des tontines apparaitront ici</p>
            <a href="{{ route('admin.tontines.create') }}" class="btn btn-primary btn-sm">Creer une tontine</a>
        </div>
        @endif
    </div>
</div>

@if($tontinesParOrganisateur->count() > 0)
<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Tontines par organisateur</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="border-0">Organisateur</th>
                        <th class="border-0">Nombre de tontines</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tontinesParOrganisateur as $org)
                    <tr>
                        <td>{{ $org->name }}</td>
                        <td><span class="badge bg-primary">{{ $org->tontines_count }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@section('extrajs')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.2/dist/chart.umd.js"></script>
<script>
    const moisLabels = ['Jan', 'Fev', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Aout', 'Sep', 'Oct', 'Nov', 'Dec'];
    const cotisationsData = new Array(12).fill(0);
    
    @foreach($cotisationsParMois as $c)
        cotisationsData[{{ $c->mois - 1 }}] = {{ $c->total }};
    @endforeach

    new Chart(document.getElementById('cotisationsChart'), {
        type: 'bar',
        data: {
            labels: moisLabels,
            datasets: [{
                label: 'Cotisations (FCFA)',
                data: cotisationsData,
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    @if($tontines->count() > 0)
    const tontineLabels = [
        @foreach($tontines as $t)
            "{{ $t->nom }}",
        @endforeach
    ];
    const tontineData = [
        @foreach($tontines as $t)
            {{ $t->cotisations_count }},
        @endforeach
    ];

    new Chart(document.getElementById('tontinesChart'), {
        type: 'doughnut',
        data: {
            labels: tontineLabels,
            datasets: [{
                data: tontineData,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)',
                    'rgba(255, 159, 64, 0.7)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true
        }
    });
    @endif
</script>
@endsection
@endsection

@section('contenue')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Membres</h5>
                <p class="card-text display-4">{{ $stats['totalMembres'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Tontines</h5>
                <p class="card-text display-4">{{ $stats['totalTontines'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Cotisations</h5>
                <p class="card-text display-4">{{ $stats['totalCotisations'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title">Montant Total</h5>
                <p class="card-text display-4">{{ number_format($stats['montantTotal'], 0, ',', ' ') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Cotisations par mois</h5>
            </div>
            <div class="card-body">
                <canvas id="cotisationsChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Tontines</h5>
            </div>
            <div class="card-body">
                <canvas id="tontinesChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<h3>Cotisations récentes</h3>
<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>Membre</th>
                <th>Tontine</th>
                <th>Montant</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentCotisations as $cotisation)
            <tr>
                <td>{{ $cotisation->membre->nom ?? 'N/A' }}</td>
                <td>{{ $cotisation->tontine->nom ?? 'N/A' }}</td>
                <td>{{ number_format($cotisation->montant, 0, ',', ' ') }}</td>
                <td>{{ $cotisation->created_at->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Aucune cotisation</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@section('extrajs')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.2/dist/chart.umd.js"></script>
<script>
    const moisLabels = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];
    const cotisationsData = new Array(12).fill(0);
    
    @foreach($cotisationsParMois as $c)
        cotisationsData[{{ $c->mois - 1 }}] = {{ $c->total }};
    @endforeach

    new Chart(document.getElementById('cotisationsChart'), {
        type: 'bar',
        data: {
            labels: moisLabels,
            datasets: [{
                label: 'Cotisations (FCFA)',
                data: cotisationsData,
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    const tontineLabels = [
        @foreach($tontines as $t)
            "{{ $t->nom }}",
        @endforeach
    ];
    const tontineData = [
        @foreach($tontines as $t)
            {{ $t->cotisations_count }},
        @endforeach
    ];

    new Chart(document.getElementById('tontinesChart'), {
        type: 'doughnut',
        data: {
            labels: tontineLabels,
            datasets: [{
                data: tontineData,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.5)',
                    'rgba(54, 162, 235, 0.5)',
                    'rgba(255, 206, 86, 0.5)',
                    'rgba(75, 192, 192, 0.5)',
                    'rgba(153, 102, 255, 0.5)'
                ]
            }]
        },
        options: {
            responsive: true
        }
    });
</script>
@endsection
@endsection
