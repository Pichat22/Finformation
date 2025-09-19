@extends('layouts.app')
@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-warning text-white">
            <h3>Détail Déclaration N° {{$declaration->id}}</h3>
        </div>
        <div class="card-body">
            
        <p> <strong>Numero:</strong> {{$declaration->numero}}</p>
        <p> <strong>Date de declration:</strong> {{$declaration->datedeclaration}}</p>
        <p> <strong>Nouveau né:</strong> {{$declaration->nouveauneid}}</p>
        <p> <strong>Hopital:</strong> {{$declaration->hopitalid}}</p>
        </div>
    </div>
</div>
@endsection
