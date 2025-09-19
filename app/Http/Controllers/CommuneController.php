<?php

namespace App\Http\Controllers;

use App\Models\Commune;
use Illuminate\Http\Request;

class CommuneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $commune=Commune::all();
        return view('communes.liste',compact('commune'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('communes.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $commune = new Commune();
        $commune->nom = $request->input('nom');
        $commune->rigiion = $request->input('rigiion');
        $commune->codepostale = $request->input('codepostale');
        $commune->save();
        return redirect()->route('communes.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Commune $commune)
    {
        return view('communes.detail',compact('commune'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Commune $commune)
    {
        return view('communes.edit',compact('commune'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Commune $commune)
    {
        
        $commune->nom = $request->input('nom');
        $commune->rigiion = $request->input('rigiion');
        $commune->codepostale = $request->input('codepostale');
        $commune->save();
        return redirect()->route('communes.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Commune $commune)
    {
        $commune->delete();
        return redirect()->route('communes.index');

    }
}
