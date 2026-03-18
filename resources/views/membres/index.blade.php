<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membres - Tontine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Liste des Membres</h1>
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('membres.create') }}" class="btn btn-primary mb-3">Ajouter un membre</a>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($membres as $membre)
                <tr>
                    <td>{{ $membre->id }}</td>
                    <td>{{ $membre->nom }}</td>
                    <td>{{ $membre->email }}</td>
                    <td>{{ $membre->telephone }}</td>
                    <td>
                        <a href="{{ route('membres.show', $membre) }}" class="btn btn-info btn-sm">Voir</a>
                        <a href="{{ route('membres.edit', $membre) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('membres.destroy', $membre) }}" method="POST" class="d-inline">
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
