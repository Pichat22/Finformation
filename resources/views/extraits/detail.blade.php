@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <div class="card shadow p-4">
        <h1 class="text-center mb-3">Extrait de naissance</h1>

        <p> <strong>Numero:</strong> {{$declaration->numero}}</p>
        <p> <strong>Date de declration:</strong> {{$declaration->datedeclaration}}</p>
        <p> <strong>Nom du nouveau né:</strong> {{$declaration->nouveaune->nom}}</p>
        <p> <strong>Prenom:</strong> {{$declaration->nouveaune->prenom}}</p>
        <p> <strong>Datenaissance:</strong> {{$declaration->nouveaune->datenaissance}}</p>
        <p> <strong>Heurenaissance:</strong> {{$declaration->nouveaune->heurenaissance}}</p>
        <p> <strong>Sexe:</strong> {{$declaration->nouveaune->sexe}}</p>
        <p> <strong>Nom de l'hopital:</strong> {{$declaration->hopital->nom}}</p>
        <p> <strong>Adresse:</strong> {{$declaration->hopital->adresse}}</p>
        <p> <strong>Telephone:</strong> {{$declaration->hopital->telephone}}</p>
        


    </div>

</div>
@endsection