<?php

namespace App\Http\Controllers;

use App\Models\Hopital;
use App\Models\Registre;
use App\Models\Nouveaune;
use Illuminate\Http\Request;
use App\Models\Declarationnaissance;

class DeclarationnaissanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $declaration=Declarationnaissance::all();
        return view('declarations.liste',compact('declaration'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $nouveaunes=Nouveaune::all();
        $hopitaux=Hopital::all();        
        return view('declarations.form', compact('nouveaunes','hopitaux'));
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        


        $registre = new Registre();
        $registre->numero = 'REG'.uniqid();
        $registre->annee = 2025;
        $registre->date = now();
        $registre->dateacte = now() ;
        $registre->lieu = 'Dakar';
        $registre->save();

    
        $declaration = new Declarationnaissance();
        $declaration->numero = $request->input('numero');
        $declaration->datedeclaration = $request->input('datedeclaration');
        $declaration->nouveauneid = $request->input('nouveauneid');
        $declaration->hopitalid = $request->input('hopitalid');
        $declaration->registreid = $registre->id;
        $declaration->userid = auth()->id();
        $declaration->save();
        return redirect()->route('declarations.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Declarationnaissance $declaration)
    {
        return view('declarations.detail',compact('declaration'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Declarationnaissance $declaration)
    {

        $nouveaunes=Nouveaune::all();
        $hopitaux=Hopital::all();        
        return view('declarations.edit', compact('declaration','nouveaunes','hopitaux'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Declarationnaissance $declaration)
    {
        $declaration->numero = $request->input('numero');
        $declaration->datedeclaration = $request->input('datedeclaration');
        $declaration->nouveauneid = $request->input('nouveauneid');
        $declaration->hopitalid = $request->input('hopitalid');
        $declaration->save();
        return redirect()->route('declarations.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Declarationnaissance $declaration)
    {
        // if($declaration->registre) {
        //     $declaration->registre->delete();
        // }
        $declaration->delete();
        return redirect()->route('declarations.index');
    }
}
