@extends('organisateur.app')

@section('titre')
Membres - NATT BI
@endsection

@section('contenu')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-0">Mes Membres</h1>
        <p class="text-muted mb-0 small">Gerez vos membres</p>
    </div>
    <a href="{{ route('organisateur.membres.create') }}" class="btn btn-success">
        <i class="bi bi-person-plus me-2"></i>Nouveau Membre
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
        @if($membres->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="border-0">Nom</th>
                        <th class="border-0 d-none d-md-table-cell">Email</th>
                        <th class="border-0">Telephone</th>
                        <th class="border-0">Cotisations</th>
                        <th class="border-0">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($membres as $membre)
                    <tr>
                        <td class="fw-medium">{{ $membre->nom }}</td>
                        <td class="d-none d-md-table-cell">{{ $membre->email }}</td>
                        <td>{{ $membre->telephone }}</td>
                        <td><span class="badge bg-info">{{ $membre->cotisations_count }}</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('organisateur.membres.show', $membre) }}" class="btn btn-outline-info" title="Voir">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('organisateur.membres.edit', $membre) }}" class="btn btn-outline-warning" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('organisateur.membres.destroy', $membre) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Supprimer" onclick="return confirm('Voulez-vous supprimer ce membre?')">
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
            {{ $membres->links() }}
        </div>
        @else
        <div class="text-center text-muted py-5 px-3">
            <i class="bi bi-people fs-1 text-secondary"></i>
            <h5 class="mt-3">Aucun membre</h5>
            <p>Ajoutez vos premiers membres pour commencer</p>
            <a href="{{ route('organisateur.membres.create') }}" class="btn btn-success">
                <i class="bi bi-person-plus me-2"></i>Ajouter un membre
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
