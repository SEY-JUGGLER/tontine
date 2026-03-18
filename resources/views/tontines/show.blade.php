<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la Tontine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Détails de la Tontine</h1>
        
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $tontine->nom }}</h5>
                <p class="card-text"><strong>Montant:</strong> {{ number_format($tontine->montant, 2) }} €</p>
                <p class="card-text"><strong>Date de début:</strong> {{ $tontine->date_debut }}</p>
                <p class="card-text"><strong>Créé le:</strong> {{ $tontine->created_at }}</p>
            </div>
        </div>
        
        <a href="{{ route('tontines.index') }}" class="btn btn-secondary mt-3">Retour</a>
    </div>
</body>
</html>
