@extends('organisateur.app')

@section('titre')
Cotisation - NATT BI
@endsection

@section('contenu')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Details de la Cotisation</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('organisateur.cotisations.index') }}" class="btn btn-sm btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Informations</h5>
            </div>
            <div class="card-body">
                <p><strong>Membre:</strong> {{ $cotisation->membre->nom ?? 'N/A' }}</p>
                <p><strong>Tontine:</strong> {{ $cotisation->tontine->nom ?? 'N/A' }}</p>
                <p><strong>Montant:</strong> {{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</p>
                <p><strong>Date de paiement:</strong> {{ $cotisation->date_paiement->format('d/m/Y') }}</p>
                <p><strong>Enregistre le:</strong> {{ $cotisation->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
