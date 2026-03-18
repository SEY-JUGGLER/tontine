<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un Tour</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Créer un Tour</h1>
        
        <form action="{{ route('tours.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="tontine_id" class="form-label">Tontine</label>
                <select name="tontine_id" id="tontine_id" class="form-control" required>
                    <option value="">Sélectionner une tontine</option>
                    @foreach($tontines as $tontine)
                        <option value="{{ $tontine->id }}">{{ $tontine->nom }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="membre_id" class="form-label">Membre</label>
                <select name="membre_id" id="membre_id" class="form-control" required>
                    <option value="">Sélectionner un membre</option>
                    @foreach($membres as $membre)
                        <option value="{{ $membre->id }}">{{ $membre->nom }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="ordre_passage" class="form-label">Ordre de passage</label>
                <input type="number" name="ordre_passage" id="ordre_passage" class="form-control" min="1" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('tours.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</body>
</html>
