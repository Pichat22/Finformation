@extends('layouts.app')
@section('content')

<div class="col-4 ms-5" >
<h1 class="mt-5 text-center ">Formulaire d'ajout</h1>

<form action="{{route('hopitaux.store')}}" method="POST">
    @csrf
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Nom</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="nom" >
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Adresse</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="adresse" >
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Telephone</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="telephone" >
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Commune</label>
  
    <select class="form-select" aria-label="Default select example" name="communeid" required>
  <option selected>Selectionnez une commune</option>
  @foreach($commune as $commune)
  <option value="{{$commune->id}}">{{$commune->nom}}</option>
  @endforeach 
</select>
    </div>
  <button type="submit" class="btn btn-primary">Envoyer</button>
</form>
</div>
<div class="col-8">
        <img src="{{asset('images/registre.png')}}"  alt="" srcset="">
    </div>
@endsection