<?php

namespace App\Http\Controllers;

use App\Models\Nouveaune;
use Illuminate\Http\Request;

class NouveauneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nouveaune=Nouveaune::all();
        $hopital=Nouveaune::all();
        return view('nouveaunes.liste',compact('nouveaune')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('nouveaunes.form');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nouveaune = new Nouveaune();
        $nouveaune->nom = $request->input('nom');
        $nouveaune->prenom = $request->input('prenom');
        $nouveaune->datenaissance = $request->input('datenaissance');
        $nouveaune->heurenaissance = $request->input('heurenaissance');
        $nouveaune->sexe = $request->input('sexe');
        $nouveaune->save();
        return redirect()->route('nouveaunes.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Nouveaune $nouveaune)
    {
        return view('nouveaunes.detail',compact('nouveaune')); 

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Nouveaune $nouveaune)
    {
        return view('nouveaunes.edit',compact('nouveaune')); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Nouveaune $nouveaune)
    {

        $nouveaune->nom = $request->input('nom');
        $nouveaune->prenom = $request->input('prenom');
        $nouveaune->datenaissance = $request->input('datenaissance');
        $nouveaune->heurenaissance = $request->input('heurenaissance');
        $nouveaune->sexe = $request->input('sexe');
        $nouveaune->save();
        return redirect()->route('nouveaunes.index');   
     }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Nouveaune $nouveaune)
    {
        $nouveaune->delete();
        return redirect()->route('nouveaunes.index');   


    }
}
