@extends('admin.app')

@section('titre')
Tontines - NATT BI
@endsection

@section('contenu')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Gestion des Tontines</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.tontines.create') }}" class="btn btn-sm btn-success">
            <i class="bi bi-plus-circle"></i> Nouvelle Tontine
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-success">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Montant</th>
                <th>Date de debut</th>
                <th>Membres</th>
                <th>Cotisations</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tontines as $tontine)
            <tr>
                <td>{{ $tontine->id }}</td>
                <td>{{ $tontine->nom }}</td>
                <td>{{ number_format($tontine->montant, 0, ',', ' ') }} FCFA</td>
                <td>{{ $tontine->date_debut->format('d/m/Y') }}</td>
                <td><span class="badge bg-primary">{{ $tontine->membres_count }}</span></td>
                <td><span class="badge bg-info">{{ $tontine->cotisations_count }}</span></td>
                <td>
                    <a href="{{ route('admin.tontines.show', $tontine) }}" class="btn btn-sm btn-info">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('admin.tontines.edit', $tontine) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('admin.tontines.destroy', $tontine) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous supprimer cette tontine?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Aucune tontine trouvee</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    {{ $tontines->links() }}
</div>
@endsection
