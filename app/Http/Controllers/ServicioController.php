<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $servicios = Servicio::all();

        return view('servicios.index', compact('servicios'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('servicios.create');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|max:100',
            'descripcion' => 'nullable',
            'precio' => 'required|numeric',
            'duracion_estimada' => 'required|integer',
            'estado' => 'required|max:30'
        ]);

        $datos['user_id'] = Auth::id();

        Servicio::create($datos);

        return redirect()->route('servicios.index');
    }


    /**
     * Display the specified resource.
     */
    public function show(Servicio $servicio)
    {
        return view('servicios.show', compact('servicio'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Servicio $servicio)
    {
        return view('servicios.edit', compact('servicio'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Servicio $servicio)
    {
        $datos = $request->validate([
            'nombre' => 'required|max:100',
            'descripcion' => 'nullable',
            'precio' => 'required|numeric',
            'duracion_estimada' => 'required|integer',
            'estado' => 'required|max:30'
        ]);

        $servicio->update($datos);

        return redirect()->route('servicios.index');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Servicio $servicio)
    {
        $servicio->delete();

        return redirect()->route('servicios.index');
    }
}