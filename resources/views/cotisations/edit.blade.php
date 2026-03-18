<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la Cotisation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Modifier la Cotisation</h1>
        
        <form action="{{ route('cotisations.update', $cotisation) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="membre_id" class="form-label">Membre</label>
                <select name="membre_id" id="membre_id" class="form-control" required>
                    @foreach($membres as $membre)
                        <option value="{{ $membre->id }}" {{ $cotisation->membre_id == $membre->id ? 'selected' : '' }}>{{ $membre->nom }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="tontine_id" class="form-label">Tontine</label>
                <select name="tontine_id" id="tontine_id" class="form-control" required>
                    @foreach($tontines as $tontine)
                        <option value="{{ $tontine->id }}" {{ $cotisation->tontine_id == $tontine->id ? 'selected' : '' }}>{{ $tontine->nom }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="montant" class="form-label">Montant</label>
                <input type="number" name="montant" id="montant" class="form-control" step="0.01" value="{{ $cotisation->montant }}" required>
            </div>
            
            <div class="mb-3">
                <label for="date_paiement" class="form-label">Date de paiement</label>
                <input type="date" name="date_paiement" id="date_paiement" class="form-control" value="{{ $cotisation->date_paiement }}" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('cotisations.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</body>
</html>
