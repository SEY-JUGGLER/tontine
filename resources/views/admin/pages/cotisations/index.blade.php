@extends('admin.app')

@section('titre')
Cotisations - NATT BI
@endsection

@section('contenu')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Gestion des Cotisations</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.cotisations.create') }}" class="btn btn-sm btn-success">
            <i class="bi bi-plus-circle"></i> Nouvelle Cotisation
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
                <th>Membre</th>
                <th>Tontine</th>
                <th>Montant</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cotisations as $cotisation)
            <tr>
                <td>{{ $cotisation->id }}</td>
                <td>{{ $cotisation->membre->nom ?? 'N/A' }}</td>
                <td>{{ $cotisation->tontine->nom ?? 'N/A' }}</td>
                <td>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                <td>{{ $cotisation->date_paiement->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('admin.cotisations.show', $cotisation) }}" class="btn btn-sm btn-info">
                        <i class="bi bi-eye"></i>
                    </a>
                    <form action="{{ route('admin.cotisations.destroy', $cotisation) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous supprimer cette cotisation?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Aucune cotisation trouvee</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    {{ $cotisations->links() }}
</div>
@endsection
