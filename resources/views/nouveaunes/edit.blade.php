@extends('layouts.app')
@section('content')

<div class="col-4 ms-5 mt-3">
    <h1 class="ms-5 text-center">Formulaire d'ajout</h1>

    <form action="{{route('nouveaunes.update',$nouveaune->id)}}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Nom</label>
            <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="nom" value="{{$nouveaune->nom}}" required>
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Prenom</label>
            <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="prenom" value="{{$nouveaune->prenom}}" required>
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Date de naissance</label>
            <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"
                name="datenaissance" value="{{$nouveaune->datenaissance}}" required>
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Heure de naissance</label>
            <input type="time" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"
                name="heurenaissance" value="{{$nouveaune->heurenaissance}}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Sexe</label>
            <select class="form-select" name="sexe" value="{{$nouveaune->sexe}}" required>
                <option value="">Choisir un sexe</option>
                <option value="M">Masculin</option>
                <option value="F">Féminin</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Envoyer</button>
    </form>
</div>
<div class="col-8 ">
        <img src="{{asset('images/registre.png')}}" width="300"  alt="" srcset="">
    </div>
@endsection