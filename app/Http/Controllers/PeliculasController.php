<?php

namespace App\Http\Controllers;

use App\Models\Pelicula;
use Illuminate\Http\Request;

class PeliculasController extends Controller
{
    public function index(){

    }

    public function create(){
        return view('create');
    }

    public function store (Request $request){
        
        $validated = $request->validate([
        'name' => 'required|string|max:255',
        'director' => 'required|string|max:255',
        'tiempo' => 'required|integer|min:1',
        ]);

        Pelicula::create($validated);
        /* sin asignacion masiva
        $pelicula = new Pelicula();

        $pelicula->name = $request->input('name');
        $pelicula->director = $request->input('director');
        $pelicula->tiempo = $request->input('tiempo');

        $pelicula->save();*/

        return redirect()->route('dashboard')->with('status', 'pelicula-guardada');
    }

    public function show(Pelicula $pelicula){
        return view('show',compact('pelicula'));
    }

    public function update(Request $request,Pelicula $pelicula){
 
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'director' => 'required|string|max:255',
            'tiempo' => 'required|integer|min:1',
        ]);

        $pelicula->update($validated);

        return redirect()->route('dashboard')->with('status', 'pelicula-actualizada');

    }

    public function destroy(Pelicula $pelicula)
    {                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       
        $pelicula->delete();
        return redirect()->route('dashboard')->with('status', 'pelicula-deleted');
    }


}
