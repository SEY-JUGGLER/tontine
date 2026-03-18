@extends('admin.app')

@section('titre')
Tours - NATT BI
@endsection

@section('contenu')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Gestion des Tours</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.tours.create') }}" class="btn btn-sm btn-success">
            <i class="bi bi-plus-circle"></i> Nouveau Tour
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
                <th>Tontine</th>
                <th>Membre</th>
                <th>Ordre de passage</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tours as $tour)
            <tr>
                <td>{{ $tour->id }}</td>
                <td>{{ $tour->tontine->nom ?? 'N/A' }}</td>
                <td>{{ $tour->membre->nom ?? 'N/A' }}</td>
                <td>{{ $tour->ordre_passage }}</td>
                <td>
                    <a href="{{ route('admin.tours.show', $tour) }}" class="btn btn-sm btn-info">
                        <i class="bi bi-eye"></i>
                    </a>
                    <form action="{{ route('admin.tours.destroy', $tour) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous supprimer ce tour?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Aucun tour trouve</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    {{ $tours->links() }}
</div>
@endsection
