<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du Membre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Détails du Membre</h1>
        
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $membre->nom }}</h5>
                <p class="card-text"><strong>Email:</strong> {{ $membre->email }}</p>
                <p class="card-text"><strong>Téléphone:</strong> {{ $membre->telephone }}</p>
                <p class="card-text"><strong>Créé le:</strong> {{ $membre->created_at }}</p>
            </div>
        </div>
        
        <a href="{{ route('membres.index') }}" class="btn btn-secondary mt-3">Retour</a>
    </div>
</body>
</html>
