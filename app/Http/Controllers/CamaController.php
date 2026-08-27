<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cama;

class CamaController extends Controller
{
    // Mostrar todas las camas
    public function index()
    {
        $camas = Cama::all();
        return view('camas.index', compact('camas'));
    }

    // Mostrar formulario para crear nueva cama
    public function create()
    {
        $cama = new Cama();
        return view('camas.create', compact('cama'));
    }

    // Guardar nueva cama
    public function store(Request $request)
    {
        $request->validate([
            'id_cama' => 'required|string',
            'id_planta' => 'required|string'
        ]);

        Cama::create($request->all());

        return redirect()->route('camas.index')->with('success', 'Cama registrada correctamente.');
    }

    // Mostrar formulario para editar una cama
    public function edit(Cama $cama)
    {
        return view('camas.edit', compact('cama'));
    }

    // Actualizar cama
    public function update(Request $request, Cama $cama)
    {
        $request->validate([
            'id_cama' => 'required|string',
            'id_planta' => 'required|string'
        ]);

        $cama->update($request->all());

        return redirect()->route('camas.index')->with('success', 'Cama actualizada correctamente.');
    }

    // Eliminar cama
    public function destroy(Cama $cama)
    {
        $cama->delete();

        return redirect()->route('camas.index')->with('success', 'Cama eliminada correctamente.');
    }

    // Buscar cama por id_cama
    public function search(Request $request)
    {
        $request->validate([
            'busqueda' => 'required|string'
        ]);

        $busqueda = $request->input('busqueda');
        $camas = Cama::where('id_cama', 'like', "%$busqueda%")
                     ->orWhere('id_planta', 'like', "%$busqueda%")
                     ->get();

        return view('camas.search', compact('camas', 'busqueda'));
    }
}
