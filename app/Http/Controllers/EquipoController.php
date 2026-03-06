<?php

namespace App\Http\Controllers;
use App\Models\Liga;
use App\Models\Equipo;
use Illuminate\Http\Request;



class EquipoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $equipos = Equipo::all();
        return view('equipos.index', compact('equipos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ligas = Liga::all(); // Obtener todas las ligas para el dropdown
        // retorno a la vista donde se va a mostrar el formulario
        return view('equipos.create', compact('ligas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validacion de los datos que vienen del formulario
        $request->validate([
            'nombre' => 'required',
            'entrenador' => 'required',
            'estadio' => 'required',
            'ciudad' => 'required',
            'liga_id' => 'required|exists:ligas,id',
            'anio_fundacion' => 'required',
        ]);

        // creacion del nuevo equipo
        Equipo::create($request->all());

        // redireccion a la vista de listado de equipos con un mensaje de exito
        return redirect('/equipos')->with('success', 'Equipo creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Equipo $equipo)
    {
        $equipo->load('liga');
        
        return view('equipos.show', compact('equipo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(equipo $equipo)
    {
        $ligas = Liga::all(); // Obtener todas las ligas para el dropdown
        return view('equipos.edit', compact('equipo', 'ligas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, equipo $equipo)
    {
        // validacion de los datos que vienen del formulario
        $request->validate([
            'nombre' => 'required',
            'entrenador' => 'required',
            'estadio' => 'required',
            'ciudad' => 'required',
            'liga_id' => 'required|exists:ligas,id',
            'anio_fundacion' => 'required',
        ]);

        // actualizacion del equipo
        $equipo->update($request->all());

        // redireccion a la vista de listado de equipos con un mensaje de exito
        return redirect('/equipos')->with('success', 'Equipo actualizado exitosamente.');    

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(equipo $equipo)
    {
        $equipo->delete();
        return redirect('/equipos')->with('success', 'Equipo eliminado exitosamente.');
    }
}

