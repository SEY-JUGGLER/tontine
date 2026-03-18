@extends('admin.app')

@section('titre')
Membre - NATT BI
@endsection

@section('contenu')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">{{ $membre->nom }}</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.membres.index') }}" class="btn btn-sm btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Details du Membre</h5>
            </div>
            <div class="card-body">
                <p><strong>Nom:</strong> {{ $membre->nom }}</p>
                <p><strong>Email:</strong> {{ $membre->email }}</p>
                <p><strong>Telephone:</strong> {{ $membre->telephone }}</p>
                <p><strong>Cotisations:</strong> {{ $membre->cotisations_count }}</p>
                <p><strong>Inscrit le:</strong> {{ $membre->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
