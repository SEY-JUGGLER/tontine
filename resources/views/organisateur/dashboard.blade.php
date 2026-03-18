@extends('organisateur.app')

@section('titre')
Mon Dashboard - NATT BI
@endsection

@section('contenu')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <div>
        <h1 class="h2 mb-0">Bienvenue, {{ auth()->user()->name }}!</h1>
        <p class="text-muted mb-0">Gerez vos tontines et membres</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <div class="text-primary mb-2">
                    <i class="bi bi-people-fill fs-1"></i>
                </div>
                <h3 class="mb-0">{{ $stats['totalMembres'] }}</h3>
                <p class="text-muted mb-0 small">Mes Membres</p>
                <a href="{{ route('organisateur.membres.index') }}" class="btn btn-sm btn-outline-primary mt-2">Gerer</a>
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
                <p class="text-muted mb-0 small">Mes Tontines</p>
                <a href="{{ route('organisateur.tontines.index') }}" class="btn btn-sm btn-outline-success mt-2">Gerer</a>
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
                <p class="text-muted mb-0 small">Cotisations</p>
                <a href="{{ route('organisateur.cotisations.index') }}" class="btn btn-sm btn-outline-warning mt-2">Gerer</a>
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
                <p class="text-muted mb-0 small">Total (FCFA)</p>
            </div>
        </div>
    </div>
</div>

@if($stats['totalTontines'] > 0 && $tontines->count() > 0)
<div class="row mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Mes Tontines</h5>
                <a href="{{ route('organisateur.tontines.index') }}" class="btn btn-sm btn-outline-success">Voir tout</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0">Nom</th>
                                <th class="border-0">Montant</th>
                                <th class="border-0">Membres</th>
                                <th class="border-0">Cotisations</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tontines->take(5) as $tontine)
                            <tr>
                                <td>{{ $tontine->nom }}</td>
                                <td>{{ number_format($tontine->montant, 0, ',', ' ') }} FCFA</td>
                                <td><span class="badge bg-primary">{{ $tontine->membres_count }}</span></td>
                                <td><span class="badge bg-success">{{ $tontine->cotisations_count }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Actions rapides</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('organisateur.tontines.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle me-2"></i>Nouvelle Tontine
                    </a>
                    <a href="{{ route('organisateur.membres.create') }}" class="btn btn-primary">
                        <i class="bi bi-person-plus me-2"></i>Nouveau Membre
                    </a>
                    <a href="{{ route('organisateur.cotisations.create') }}" class="btn btn-warning">
                        <i class="bi bi-credit-card me-2"></i>Nouvelle Cotisation
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Cotisations recentes</h5>
        <a href="{{ route('organisateur.cotisations.index') }}" class="btn btn-sm btn-outline-success">Voir tout</a>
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
            <p>Enregistrez votre premiere cotisation</p>
            @if($stats['totalTontines'] > 0 && $stats['totalMembres'] > 0)
            <a href="{{ route('organisateur.cotisations.create') }}" class="btn btn-success btn-sm">Enregistrer une cotisation</a>
            @elseif($stats['totalTontines'] == 0)
            <a href="{{ route('organisateur.tontines.create') }}" class="btn btn-success btn-sm">Creer une tontine</a>
            @else
            <a href="{{ route('organisateur.membres.create') }}" class="btn btn-primary btn-sm">Ajouter un membre</a>
            @endif
        </div>
        @endif
    </div>
</div>

@if($stats['totalTontines'] == 0 && $stats['totalMembres'] == 0)
<div class="alert alert-info mt-4" role="alert">
    <h4 class="alert-heading"><i class="bi bi-info-circle me-2"></i>Bienvenue!</h4>
    <p class="mb-0">Pour commencer, vous pouvez:</p>
    <hr>
    <ol class="mb-0">
        <li><a href="{{ route('organisateur.tontines.create') }}" class="alert-link">Creer votre premiere tontine</a></li>
        <li><a href="{{ route('organisateur.membres.create') }}" class="alert-link">Ajouter des membres</a></li>
        <li><a href="{{ route('organisateur.cotisations.create') }}" class="alert-link">Enregistrer des cotisations</a></li>
    </ol>
</div>
@endif
@endsection

@section('contenu')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Bienvenue, {{ auth()->user()->name }}!</h1>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Mes Membres</h5>
                <p class="card-text display-4">{{ $stats['totalMembres'] }}</p>
                <a href="{{ route('organisateur.membres.index') }}" class="btn btn-light">Gerer</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Mes Tontines</h5>
                <p class="card-text display-4">{{ $stats['totalTontines'] }}</p>
                <a href="{{ route('organisateur.tontines.index') }}" class="btn btn-light">Gerer</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Cotisations</h5>
                <p class="card-text display-4">{{ $stats['totalCotisations'] }}</p>
                <a href="{{ route('organisateur.cotisations.index') }}" class="btn btn-light">Gerer</a>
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

<h3>Cotisations recentes</h3>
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
@endsection
