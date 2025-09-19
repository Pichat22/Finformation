@extends('layouts.app')
@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header  text-black">
            <h3>Détail Hôpital N° {{$hopitaux->id}}</h3>
        </div>
        <div class="card-body">
            <p><strong>Nom :</strong> {{$hopitaux->nom}}</p>
            <p><strong>Adresse :</strong> {{$hopitaux->adresse}}</p>
            <p><strong>Telephone :</strong> {{$hopitaux->telephone}}</p>
            <p><strong>Commune :</strong> {{$hopitaux->communeid}}</p>
        </div>
    </div>
</div>
@endsection
