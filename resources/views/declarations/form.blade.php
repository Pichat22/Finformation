@extends('layouts.app')
@section('content')

<div class="col-4 ms-5" >
<h1>Formulaire d'ajout</h1>

<form action="{{route('declarations.store')}}" method="POST">
    @csrf
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Numero</label>
    <input type="number" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="numero" >
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Date de declaration</label>
    <input type="date" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="datedeclaration" >
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Nouveau né</label>
  
    <select class="form-select" aria-label="Default select example" name="nouveauneid" required>
  <option selected>Selectionnez un nouveau né</option>
  @foreach($nouveaunes as $nouveaune)
  <option value="{{$nouveaune->id}}">{{$nouveaune->nom}} {{$nouveaune->prenom}} {{$nouveaune->datenaissance}} {{$nouveaune->heurenaissance}} {{$nouveaune->sexe}}</option>
  @endforeach 
</select>
    </div>
  
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Hopital</label>
  
    <select class="form-select" aria-label="Default select example" name="hopitalid" required>
  <option selected>Selectionnez un hopital</option>
  @foreach($hopitaux as $hopital)
  <option value="{{$hopital->id}}">{{$hopital->nom}} {{$hopital->adresse}} {{$hopital->telephone}}</option>
  @endforeach 
</select>
    </div>
  <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>
</div>
<div class="col-8">
        <img src="{{asset('images/registre.png')}}"  alt="" srcset="">
    </div>
@endsection