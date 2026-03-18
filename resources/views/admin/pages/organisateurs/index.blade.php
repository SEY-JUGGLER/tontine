@extends('admin.app')

@section('titre')
Organisateurs - NATT BI
@endsection

@section('contenu')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Gestion des Organisateurs</h1>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-success">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Date d'inscription</th>
            </tr>
        </thead>
        <tbody>
            @forelse($organisateurs as $org)
            <tr>
                <td>{{ $org->id }}</td>
                <td>{{ $org->name }}</td>
                <td>{{ $org->email }}</td>
                <td>{{ $org->created_at->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Aucun organisateur trouve</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    {{ $organisateurs->links() }}
</div>
@endsection
