<?php

namespace App\Http\Controllers;

use App\Models\Commune;
use App\Models\Hopital;
use Illuminate\Http\Request;

class HopitalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $hopital=Hopital::all();
        return view('hopitaux.liste',compact('hopital'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $commune=Commune::all();
       
        return view('hopitaux.form',compact('commune'));    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $hopital = new Hopital();
        $hopital->nom = $request->input('nom');
        $hopital->adresse = $request->input('adresse');
        $hopital->telephone = $request->input('telephone');
        $hopital->communeid = $request->input('communeid');
        $hopital->save();
        return redirect()->route('hopitaux.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Hopital $hopitaux)
    {
        return view('hopitaux.detail',compact('hopitaux'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hopital $hopitaux)
    
    {

        $communes=Commune::all();

        return view('hopitaux.edit',compact('hopitaux','communes'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hopital $hopital)
    {
        
        $hopital->nom = $request->input('nom');
        $hopital->adresse = $request->input('adresse');
        $hopital->telephone = $request->input('telephone');
        $hopital->communeid = $request->input('communeid');
        $hopital->save();
        return redirect()->route('hopitaux.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hopital $hopitaux)
    {
        $hopitaux->delete();
        return redirect()->route('hopitaux.index');

    }
}
