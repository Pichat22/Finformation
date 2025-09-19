@extends('layouts.app')
@section('content')
<div class="col-4 ms-5" >
<h1 class="ms-5 text-center">Formulaire de modification</h1>

<form action="{{route('communes.update',$commune->id)}}" method="POST">
    @csrf
    @method('PUT')
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Nom</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="nom" required value="{{$commune->nom}}" >
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Rigiion</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="rigiion" required  value="{{$commune->rigiion}}">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Codepostale</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="codepostale" required  value="{{$commune->codepostale}}">
  </div>
  <button type="submit" class="btn btn-primary">Envoyer</button>
</form>
</div>
<div class="col-8">
        <img src="{{asset('images/registre.png')}}"  alt="" srcset="">
    </div>
@endsection