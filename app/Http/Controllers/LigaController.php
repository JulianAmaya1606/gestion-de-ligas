<?php

namespace App\Http\Controllers;

use App\Models\Liga;
use Illuminate\Http\Request;

class LigaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ligas = Liga::all();
        return view('ligas.index', compact('ligas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // en el boton de agregar liga es donde esta esta ruta principalmente
        return view('ligas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validacion de los campos 
        $request->validate([
            'nombre' => 'required',
            'pais' => 'required',
            'temporada' => 'required',
            'descripcion' => 'required'          
        ]);
        // insert con eloquent
        Liga::create($request->all());
        // redireccionar a la vista de ligas
        return redirect('/ligas')->with('success', 'Liga creada exitosamente.');   
    }

    /**
     * Display the specified resource.
     */
    public function show(Liga $liga)
    {
        
        return view('ligas.show', compact('liga'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(liga $liga)
    {
        return view('ligas.edit', compact('liga'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, liga $liga)
    {
        // validacion de los campos 
        $request->validate([
            'nombre' => 'required', 
            'pais' => 'required',
            'temporada' => 'required',
            'descripcion' => 'required'          
        ]);
        // update con eloquent
        $liga->update($request->all());
        // redireccionar a la vista de ligas
        return redirect('/ligas')->with('success', 'Liga actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(liga $liga)
    {
            $liga->delete();
            return redirect('/ligas')->with('success', 'Liga eliminada exitosamente.');
    }
}
