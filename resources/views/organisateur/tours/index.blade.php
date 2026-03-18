@extends('organisateur.app')

@section('titre')
Tours - NATT BI
@endsection

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-0">Mes Tours</h1>
        <p class="text-muted mb-0 small">Gerez les tours de vos tontines</p>
    </div>
    <a href="{{ route('organisateur.tours.create') }}" class="btn btn-success">
        <i class="bi bi-calendar-plus me-2"></i>Nouveau Tour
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
        @if($tours->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="border-0">Tontine</th>
                        <th class="border-0">Membre</th>
                        <th class="border-0">Ordre</th>
                        <th class="border-0">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tours as $tour)
                    <tr>
                        <td class="fw-medium">{{ $tour->tontine->nom ?? 'N/A' }}</td>
                        <td>{{ $tour->membre->nom ?? 'N/A' }}</td>
                        <td><span class="badge bg-secondary">{{ $tour->ordre_passage }}</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('organisateur.tours.show', $tour) }}" class="btn btn-outline-info" title="Voir">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('organisateur.tours.edit', $tour) }}" class="btn btn-outline-warning" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('organisateur.tours.destroy', $tour) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Supprimer" onclick="return confirm('Voulez-vous supprimer ce tour?')">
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
            {{ $tours->links() }}
        </div>
        @else
        <div class="text-center text-muted py-5 px-3">
            <i class="bi bi-calendar-event fs-1 text-secondary"></i>
            <h5 class="mt-3">Aucun tour</h5>
            <p>Definissez les tours de passage pour vos tontines</p>
            <a href="{{ route('organisateur.tours.create') }}" class="btn btn-success">
                <i class="bi bi-calendar-plus me-2"></i>Creer un tour
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
