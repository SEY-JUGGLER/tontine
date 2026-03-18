@extends('admin.app')
@section('contenue')

<div class="input-group mb-3 mt-8">
  <span class="input-group-text" id="basic-addon1">Entrer votre nom</span>
  <input type="text" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1">
</div>

<div class="input-group mb-3">
  <input type="text" class="form-control" placeholder="Recipient’s username" aria-label="Recipient’s username" aria-describedby="basic-addon2">
  <span class="input-group-text" id="basic-addon2">Votre adresse email</span>
</div>

<div class="mb-3">
  <label for="basic-url" class="form-label">lien de votre compte watsap</label>
  <div class="input-group">
    <span class="input-group-text" id="basic-addon3">https://example.com/users/</span>
    <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3 basic-addon4">
  </div>
  <div class="form-text" id="basic-addon4">Votre engagement mensuel.</div>
</div>

<div class="input-group mb-3">
  <span class="input-group-text">Fcfa</span>
  <input type="text" class="form-control" aria-label="Amount (to the nearest dollar)">
  <span class="input-group-text">.00</span>
</div>

<div class="input-group mb-3">
  <input type="text" class="form-control" placeholder="Username" aria-label="Username">
  <span class="input-group-text">@</span>
  <input type="text" class="form-control" placeholder="Server" aria-label="Server">
</div>

<div class="input-group">
  <span class="input-group-text">Commentaire</span>
  <textarea class="form-control" aria-label="With textarea"></textarea>
</div>
@endsection