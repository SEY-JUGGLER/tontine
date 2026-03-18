<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la Cotisation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Détails de la Cotisation</h1>
        
        <div class="card">
            <div class="card-body">
                <p class="card-text"><strong>Membre:</strong> {{ $cotisation->membre->nom }}</p>
                <p class="card-text"><strong>Tontine:</strong> {{ $cotisation->tontine->nom }}</p>
                <p class="card-text"><strong>Montant:</strong> {{ number_format($cotisation->montant, 2) }} €</p>
                <p class="card-text"><strong>Date de paiement:</strong> {{ $cotisation->date_paiement }}</p>
                <p class="card-text"><strong>Créé le:</strong> {{ $cotisation->created_at }}</p>
            </div>
        </div>
        
        <a href="{{ route('cotisations.index') }}" class="btn btn-secondary mt-3">Retour</a>
    </div>
</body>
</html>
