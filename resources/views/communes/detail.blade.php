@extends('layouts.app')
@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header  text-white">
            <h3>Détail Commune N° {{$commune->id}}</h3>
        </div>
        <div class="card-body">
            <p><strong>Nom :</strong> {{$commune->nom}}</p>
            <p><strong>Rigiion :</strong> {{$commune->rigiion}}</p>
            <p><strong>Code postale :</strong> {{$commune->codepostale}}</p>
        </div>
    </div>
</div>
@endsection
