@extends('organisateur.app')

@section('titre')
Tontines - NATT BI
@endsection

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-0">Mes Tontines</h1>
        <p class="text-muted mb-0 small">Gerez vos tontines</p>
    </div>
    <a href="{{ route('organisateur.tontines.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle me-2"></i>Nouvelle Tontine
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
        @if($tontines->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="border-0">Nom</th>
                        <th class="border-0 d-none d-md-table-cell">Montant</th>
                        <th class="border-0 d-none d-lg-table-cell">Date de debut</th>
                        <th class="border-0">Membres</th>
                        <th class="border-0">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tontines as $tontine)
                    <tr>
                        <td class="fw-medium">{{ $tontine->nom }}</td>
                        <td class="d-none d-md-table-cell">{{ number_format($tontine->montant, 0, ',', ' ') }} FCFA</td>
                        <td class="d-none d-lg-table-cell">{{ $tontine->date_debut->format('d/m/Y') }}</td>
                        <td><span class="badge bg-primary">{{ $tontine->membres_count }}</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('organisateur.tontines.show', $tontine) }}" class="btn btn-outline-info" title="Voir">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('organisateur.tontines.edit', $tontine) }}" class="btn btn-outline-warning" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('organisateur.tontines.destroy', $tontine) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Supprimer" onclick="return confirm('Voulez-vous supprimer cette tontine?')">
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
            {{ $tontines->links() }}
        </div>
        @else
        <div class="text-center text-muted py-5 px-3">
            <i class="bi bi-collection fs-1 text-secondary"></i>
            <h5 class="mt-3">Aucune tontine</h5>
            <p>Commencez par creer votre premiere tontine</p>
            <a href="{{ route('organisateur.tontines.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle me-2"></i>Creer une tontine
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
