@extends('organisateur.app')

@section('titre')
Nouveau Tour - NATT BI
@endsection

@section('contenu')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Nouveau Tour</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('organisateur.tours.index') }}" class="btn btn-sm btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('organisateur.tours.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="tontine_id" class="form-label">Tontine</label>
                <select class="form-select @error('tontine_id') is-invalid @enderror" id="tontine_id" name="tontine_id" required>
                    <option value="">-- Selectionnez une tontine --</option>
                    @foreach($tontines as $tontine)
                        <option value="{{ $tontine->id }}" {{ old('tontine_id') == $tontine->id ? 'selected' : '' }}>{{ $tontine->nom }}</option>
                    @endforeach
                </select>
                @error('tontine_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="membre_id" class="form-label">Membre</label>
                <select class="form-select @error('membre_id') is-invalid @enderror" id="membre_id" name="membre_id" required>
                    <option value="">-- Selectionnez un membre --</option>
                    @foreach($membres as $membre)
                        <option value="{{ $membre->id }}" {{ old('membre_id') == $membre->id ? 'selected' : '' }}>{{ $membre->nom }}</option>
                    @endforeach
                </select>
                @error('membre_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="ordre_passage" class="form-label">Ordre de passage</label>
                <input type="number" class="form-control @error('ordre_passage') is-invalid @enderror" id="ordre_passage" name="ordre_passage" value="{{ old('ordre_passage') }}" min="1" required>
                @error('ordre_passage')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-success">Enregistrer</button>
        </form>
    </div>
</div>
@endsection
