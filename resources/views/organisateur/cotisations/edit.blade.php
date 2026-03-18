@extends('organisateur.app')

@section('titre')
Modifier Cotisation - NATT BI
@endsection

@section('contenu')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Modifier Cotisation</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('organisateur.cotisations.index') }}" class="btn btn-sm btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('organisateur.cotisations.update', $cotisation) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="membre_id" class="form-label">Membre</label>
                <select class="form-select @error('membre_id') is-invalid @enderror" id="membre_id" name="membre_id" required>
                    <option value="">-- Selectionnez un membre --</option>
                    @foreach($membres as $membre)
                        <option value="{{ $membre->id }}" {{ old('membre_id', $cotisation->membre_id) == $membre->id ? 'selected' : '' }}>{{ $membre->nom }}</option>
                    @endforeach
                </select>
                @error('membre_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="tontine_id" class="form-label">Tontine</label>
                <select class="form-select @error('tontine_id') is-invalid @enderror" id="tontine_id" name="tontine_id" required>
                    <option value="">-- Selectionnez une tontine --</option>
                    @foreach($tontines as $tontine)
                        <option value="{{ $tontine->id }}" {{ old('tontine_id', $cotisation->tontine_id) == $tontine->id ? 'selected' : '' }}>{{ $tontine->nom }}</option>
                    @endforeach
                </select>
                @error('tontine_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="montant" class="form-label">Montant (FCFA)</label>
                <input type="number" class="form-control @error('montant') is-invalid @enderror" id="montant" name="montant" value="{{ old('montant', $cotisation->montant) }}" step="0.01" required>
                @error('montant')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="date_paiement" class="form-label">Date de paiement</label>
                <input type="date" class="form-control @error('date_paiement') is-invalid @enderror" id="date_paiement" name="date_paiement" value="{{ old('date_paiement', $cotisation->date_paiement->format('Y-m-d')) }}" required>
                @error('date_paiement')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-success">Mettre a jour</button>
        </form>
    </div>
</div>
@endsection
