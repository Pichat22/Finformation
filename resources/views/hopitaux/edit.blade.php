@extends('layouts.app')
@section('content')

<div class="col-4 ms-5">
    <h1>Formulaire d'ajout</h1>

    <form action="{{route('hopitaux.update',$hopitaux->id)}}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Nom</label>
            <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="nom"
                value="{{$hopitaux->nom}}" required>
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Adresse</label>
            <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="adresse"
                value="{{$hopitaux->adresse}}" required>
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Telephone</label>
            <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"
                name="telephone" value="{{$hopitaux->telephone}}" required>
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Commune</label>

            <select class="form-select" aria-label="Default select example" name="communeid"
                 required>
                <option value="" disabled >Selectionnez une commune</option>
                @foreach($communes as $commune)
                <option value="{{$commune->id}}" {{ $hopitaux->communeid == $commune->id ? 'selected' : '' }}>
                    {{ $commune->nom }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Envoyer</button>
    </form>
</div>
<div class="col-8">
    <img src="{{asset('images/registre.png')}}" alt="" srcset="">
</div>
@endsection