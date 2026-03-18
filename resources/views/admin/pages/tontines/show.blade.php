@extends('admin.app')

@section('titre')
Tontine - NATT BI
@endsection

@section('contenu')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">{{ $tontine->nom }}</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('admin.tontines.index') }}" class="btn btn-sm btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Details de la Tontine</h5>
            </div>
            <div class="card-body">
                <p><strong>Nom:</strong> {{ $tontine->nom }}</p>
                <p><strong>Montant:</strong> {{ number_format($tontine->montant, 0, ',', ' ') }} FCFA</p>
                <p><strong>Date de debut:</strong> {{ $tontine->date_debut->format('d/m/Y') }}</p>
                <p><strong>Membres:</strong> {{ $tontine->membres_count }}</p>
                <p><strong>Cotisations:</strong> {{ $tontine->cotisations_count }}</p>
                <p><strong>Cree le:</strong> {{ $tontine->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
