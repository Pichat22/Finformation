@extends('layouts.app')
@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header  text-black">
            <h3>Détail Nouveau né N° {{$nouveaune->id}}</h3>
        </div>
        <div class="card-body">
            <p><strong>Nom :</strong> {{$nouveaune->nom}}</p>
            <p><strong>Prenom :</strong> {{$nouveaune->prenom}}</p>
            <p><strong>Date de naissance :</strong> {{$nouveaune->datenaissance}}</p>
            <p><strong>Heure de naissance :</strong> {{$nouveaune->heurenaissance}}</p>
            <p><strong>Sexe :</strong> {{$nouveaune->sexe}}</p>
        </div>
    </div>
</div>
@endsection
