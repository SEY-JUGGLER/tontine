@extends('admin.app')
@section('contenue')

  <h1>{{ $title }}</h1>
<table border="1">
  <thead>
  <tr>
    <th>Nom</th>
    <th>Cotisation</th>
    <th>Date de debut</th>
    <th>Nombre de personne</th>
    <th>Montant total</th>
  </tr>
</thead>

<tbody >
  @foreach ($tontines as $item )
  <tr>
  <td>{{ $item['nom'] }}</td>

   @if($item['cotisation']==0)
   <td class="bg-danger">Tu n'as pas de cotisation </td>
   @elseif($item['cotisation']<100)
      <td class="bg-warning">{{ $item['cotisation']}} Fcfa</td>
    @elseif($item['cotisation']>100)
    <td class="bg-success">{{ $item['cotisation'] }}</td>
   @endif

   <td>{{ $item['Datedbut'] }} </td>
    <td>{{ $item['nbPerson'] }} </td>
   
       @if($item['montanTotal']==0)
   <td class="bg-danger">Tu n'as pas de montant Total </td>
   @elseif($item['montanTotal']<100)
      <td class="bg-warning">{{ $item['montanTotal']}} Fcfa</td>
    @elseif($item['montanTotal']>100)
    <td class="bg-success">{{ $item['montanTotal'] }}</td>
   @endif
  </tr>

  @endforeach
</tbody>
</table>

@endsection

