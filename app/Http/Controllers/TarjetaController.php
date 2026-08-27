<?php

namespace App\Http\Controllers;

use App\Models\Tarjeta;
use Illuminate\Http\Request;

class TarjetaController extends Controller
{
    // Mostrar todas las tarjetas
    public function index()
    {
        $tarjetas = Tarjeta::get();
        return view('tarjetas.index', ['tarjetas' => $tarjetas]);
    }

    // Mostrar formulario para crear tarjeta
    public function create()
    {
        return view('tarjetas.create');
    }

    // Guardar nueva tarjeta en la base de datos
    public function store(Request $request)
    {
        $request->validate([
            'id_tarjeta' => 'required|string|max:255',
            'id_paciente' => 'required|numeric',
        ]);

        Tarjeta::create($request->all());
        return redirect()->route('tarjetas.index')->with('success', 'Tarjeta registrada correctamente.');
    }

    // Mostrar formulario para editar tarjeta
    public function edit(Tarjeta $tarjeta)
    {
        return view('tarjetas.edit', compact('tarjeta'));
    }

    // Actualizar tarjeta en la base de datos
    public function update(Request $request, Tarjeta $tarjeta)
    {
        $request->validate([
            'id_tarjeta' => 'required|string|max:255',
            'id_paciente' => 'required|numeric',
        ]);

        $tarjeta->update($request->all());
        return redirect()->route('tarjetas.index')->with('success', 'Tarjeta actualizada correctamente.');
    }

    // Eliminar tarjeta de la base de datos
    public function destroy(Tarjeta $tarjeta)
    {
        $tarjeta->delete();
        return redirect()->route('tarjetas.index')->with('success', 'Tarjeta eliminada correctamente.');
    }
}
