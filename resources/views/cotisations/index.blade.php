<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cotisations - Tontine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Liste des Cotisations</h1>
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('cotisations.create') }}" class="btn btn-primary mb-3">Enregistrer une cotisation</a>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Membre</th>
                    <th>Tontine</th>
                    <th>Montant</th>
                    <th>Date de paiement</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cotisations as $cotisation)
                <tr>
                    <td>{{ $cotisation->id }}</td>
                    <td>{{ $cotisation->membre->nom }}</td>
                    <td>{{ $cotisation->tontine->nom }}</td>
                    <td>{{ number_format($cotisation->montant, 2) }} €</td>
                    <td>{{ $cotisation->date_paiement }}</td>
                    <td>
                        <a href="{{ route('cotisations.show', $cotisation) }}" class="btn btn-info btn-sm">Voir</a>
                        <a href="{{ route('cotisations.edit', $cotisation) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('cotisations.destroy', $cotisation) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
