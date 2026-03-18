<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tontines - Tontine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Liste des Tontines</h1>
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('tontines.create') }}" class="btn btn-primary mb-3">Créer une tontine</a>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Montant</th>
                    <th>Date de début</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tontines as $tontine)
                <tr>
                    <td>{{ $tontine->id }}</td>
                    <td>{{ $tontine->nom }}</td>
                    <td>{{ number_format($tontine->montant, 2) }} €</td>
                    <td>{{ $tontine->date_debut }}</td>
                    <td>
                        <a href="{{ route('tontines.show', $tontine) }}" class="btn btn-info btn-sm">Voir</a>
                        <a href="{{ route('tontines.edit', $tontine) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('tontines.destroy', $tontine) }}" method="POST" class="d-inline">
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
