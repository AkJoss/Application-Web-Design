<?php

namespace App\Http\Controllers;

use App\Superhero;
use Illuminate\Http\Request;

class SuperheroController extends Controller
{
    public function index()
    {
        $superheroes = Superhero::all();
        return view('superheroes.index', compact('superheroes'));
    }

    public function create()
    {
        return view('superheroes.create');
    }

    public function store(Request $request)
    {
        Superhero::create($request->all());
        return redirect()->route('superheroes.index');
    }

    public function edit($id)
    {
        $superhero = Superhero::findOrFail($id);
        return view('superheroes.edit', compact('superhero'));
    }

    public function update(Request $request, $id)
    {
        $superhero = Superhero::findOrFail($id);
        $superhero->update($request->all());
        return redirect()->route('superheroes.index');
    }

    public function destroy($id)
    {
        Superhero::destroy($id);
        return redirect()->route('superheroes.index');
    }
}