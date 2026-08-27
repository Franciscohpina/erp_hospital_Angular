<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Planta;

class PlantaController extends Controller
{
    // Mostrar todos los registros
    public function index()
    {
        $plantas = Planta::all();
        return view('planta.index', compact('plantas'));
    }

    // Mostrar formulario para crear
    public function create()
    {
        return view('planta.create');
    }

    // Guardar un nuevo registro
    public function store(Request $request)
    {
        $request->validate([
            'id_planta' => 'required|string|max:50',
            'nombre' => 'required|string|max:100'
        ]);

        Planta::create($request->all());
        return redirect()->route('plantas.index')->with('success', 'Registro creado correctamente.');
    }

    // Mostrar formulario para editar
    public function edit(Planta $planta)
    {
        return view('planta.edit', compact('planta'));
    }

    // Actualizar un registro existente
    public function update(Request $request, Planta $planta)
    {
        $request->validate([
            'id_planta' => 'required|string|max:50',
            'nombre' => 'required|string|max:100'
        ]);

        $planta->update($request->all());
        return redirect()->route('plantas.index')->with('success', 'Registro actualizado correctamente.');
    }

    // Eliminar un registro
    public function destroy(Planta $planta)
    {
        $planta->delete();
        return redirect()->route('plantas.index')->with('success', 'Registro eliminado correctamente.');
    }

    // Búsqueda por valores
    public function search(Request $request)
    {
        $valor = $request->get('valor');
        $plantas = Planta::where('id_planta', 'LIKE', "%$valor%")
            ->orWhere('nombre', 'LIKE', "%$valor%")
            ->get();

        return view('planta.search', compact('plantas'));
    }
}