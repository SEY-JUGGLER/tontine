@extends('organisateur.app')

@section('titre')
Cotisations - NATT BI
@endsection

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-0">Mes Cotisations</h1>
        <p class="text-muted mb-0 small">Gerez vos cotisations</p>
    </div>
    <a href="{{ route('organisateur.cotisations.create') }}" class="btn btn-success">
        <i class="bi bi-credit-card me-2"></i>Nouvelle Cotisation
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        @if($cotisations->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="border-0">Membre</th>
                        <th class="border-0">Tontine</th>
                        <th class="border-0">Montant</th>
                        <th class="border-0 d-none d-lg-table-cell">Date</th>
                        <th class="border-0">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cotisations as $cotisation)
                    <tr>
                        <td class="fw-medium">{{ $cotisation->membre->nom ?? 'N/A' }}</td>
                        <td>{{ $cotisation->tontine->nom ?? 'N/A' }}</td>
                        <td>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                        <td class="d-none d-lg-table-cell">{{ $cotisation->date_paiement->format('d/m/Y') }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('organisateur.cotisations.show', $cotisation) }}" class="btn btn-outline-info" title="Voir">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('organisateur.cotisations.edit', $cotisation) }}" class="btn btn-outline-warning" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('organisateur.cotisations.destroy', $cotisation) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Supprimer" onclick="return confirm('Voulez-vous supprimer cette cotisation?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top">
            {{ $cotisations->links() }}
        </div>
        @else
        <div class="text-center text-muted py-5 px-3">
            <i class="bi bi-credit-card fs-1 text-secondary"></i>
            <h5 class="mt-3">Aucune cotisation</h5>
            <p>Enregistrez vos premieres cotisations</p>
            <a href="{{ route('organisateur.cotisations.create') }}" class="btn btn-success">
                <i class="bi bi-credit-card me-2"></i>Enregistrer une cotisation
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
