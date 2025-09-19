<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        
        $user=User::all();
        return view('users.liste',compact('user'));
    }
    public function create(){
        return view('users.form');
    }
    public function store(Request $request)
    {
        $user = new User();
        $user->name = $request->input('name');
        $user->firstname = $request->input('firstname');
        $user->email = $request->input('email');
        $user->datenaissance = $request->input('datenaissance');
        $user->save();
        return redirect()->route('users.index');
    }
    public function show(User $user)
    {
        return view('users.detail',compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.edit',compact('user'));
        
    }

    public function update(Request $request, User $user)
    {
        $user->name = $request->input('name');
        $user->firstname = $request->input('firstname');
        $user->email = $request->input('email');
        $user->datenaissance = $request->input('datenaissance');
        $user->save();
        return redirect()->route('users.index');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index');

    }
}
