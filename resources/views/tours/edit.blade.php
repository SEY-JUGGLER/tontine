<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le Tour</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Modifier le Tour</h1>
        
        <form action="{{ route('tours.update', $tour) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="tontine_id" class="form-label">Tontine</label>
                <select name="tontine_id" id="tontine_id" class="form-control" required>
                    @foreach($tontines as $tontine)
                        <option value="{{ $tontine->id }}" {{ $tour->tontine_id == $tontine->id ? 'selected' : '' }}>{{ $tontine->nom }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="membre_id" class="form-label">Membre</label>
                <select name="membre_id" id="membre_id" class="form-control" required>
                    @foreach($membres as $membre)
                        <option value="{{ $membre->id }}" {{ $tour->membre_id == $membre->id ? 'selected' : '' }}>{{ $membre->nom }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="ordre_passage" class="form-label">Ordre de passage</label>
                <input type="number" name="ordre_passage" id="ordre_passage" class="form-control" min="1" value="{{ $tour->ordre_passage }}" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('tours.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</body>
</html>
