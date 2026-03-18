@extends('admin.app')

@section('titre')
Membres - NATT BI
@endsection

@section('contenu')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Gestion des Membres</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.membres.create') }}" class="btn btn-sm btn-success">
            <i class="bi bi-plus-circle"></i> Nouveau Membre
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
                <th>Email</th>
                <th>Telephone</th>
                <th>Cotisations</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($membres as $membre)
            <tr>
                <td>{{ $membre->id }}</td>
                <td>{{ $membre->nom }}</td>
                <td>{{ $membre->email }}</td>
                <td>{{ $membre->telephone }}</td>
                <td><span class="badge bg-info">{{ $membre->cotisations_count }}</span></td>
                <td>
                    <a href="{{ route('admin.membres.show', $membre) }}" class="btn btn-sm btn-info">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('admin.membres.edit', $membre) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('admin.membres.destroy', $membre) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous supprimer ce membre?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Aucun membre trouve</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    {{ $membres->links() }}
</div>
@endsection
