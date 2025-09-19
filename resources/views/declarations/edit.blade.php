@extends('layouts.app')
@section('content')

<div class="col-4 ms-5" >
<h1>Formulaire d'ajout</h1>

<form action="{{route('declarations.update',$declaration->id)}}" method="POST">
    @csrf
    @method('put')
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Numero</label>
    <input type="number" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="numero" value="{{$declaration->numero}}" >
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Date de declaration</label>
    <input type="date" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="datedeclaration" value="{{$declaration->datedeclaration}}" >
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Nouveau né</label>
  
    <select class="form-select" aria-label="Default select example" name="nouveauneid" required>
  <option value="" disabled selected>Selectionnez un nouveau né</option>
  @foreach($nouveaunes as $nouveaune)
  <option value="{{$nouveaune->id}}">
          {{ $declaration->nouveauneid == $nouveaune->id ? 'selected' : '' }}>
          {{ $nouveaune->nom }} {{ $nouveaune->prenom }} ({{ $nouveaune->datenaissance }})
        </option>
  @endforeach 
</select>
    </div>
  
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Hopital</label>
  
    <select class="form-select" aria-label="Default select example" name="hopitalid"  required>
  <option value="" disabled selected>Selectionnez un hopital</option>
  @foreach($hopitaux as $hopital)
  <option value="{{$hopital->id}}">
          {{ $declaration->hopitalid == $hopital->id ? 'selected' : '' }}>
          {{ $hopital->nom }} - {{ $hopital->adresse }}</option>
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