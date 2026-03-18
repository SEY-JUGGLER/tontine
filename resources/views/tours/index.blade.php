<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tours - Tontine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Liste des Tours</h1>
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('tours.create') }}" class="btn btn-primary mb-3">Créer un tour</a>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tontine</th>
                    <th>Membre</th>
                    <th>Ordre de passage</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tours as $tour)
                <tr>
                    <td>{{ $tour->id }}</td>
                    <td>{{ $tour->tontine->nom }}</td>
                    <td>{{ $tour->membre->nom }}</td>
                    <td>{{ $tour->ordre_passage }}</td>
                    <td>
                        <a href="{{ route('tours.show', $tour) }}" class="btn btn-info btn-sm">Voir</a>
                        <a href="{{ route('tours.edit', $tour) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('tours.destroy', $tour) }}" method="POST" class="d-inline">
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
