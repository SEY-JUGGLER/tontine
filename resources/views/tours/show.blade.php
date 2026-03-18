<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du Tour</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Détails du Tour</h1>
        
        <div class="card">
            <div class="card-body">
                <p class="card-text"><strong>Tontine:</strong> {{ $tour->tontine->nom }}</p>
                <p class="card-text"><strong>Membre:</strong> {{ $tour->membre->nom }}</p>
                <p class="card-text"><strong>Ordre de passage:</strong> {{ $tour->ordre_passage }}</p>
                <p class="card-text"><strong>Créé le:</strong> {{ $tour->created_at }}</p>
            </div>
        </div>
        
        <a href="{{ route('tours.index') }}" class="btn btn-secondary mt-3">Retour</a>
    </div>
</body>
</html>
