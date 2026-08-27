<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PacienteCama;

class PacienteCamaController extends Controller
{
    // Mostrar todos los registros
    public function index()
    {
        $pacienteCamas = PacienteCama::all();
       return view('paciente_camas.index', compact('pacienteCamas'));
    }

    // Mostrar formulario para crear
   public function create()
{
    $pacienteCama = new PacienteCama();
    return view('paciente_camas.create', compact('pacienteCama'));
}

    // Guardar un nuevo registro
    public function store(Request $request)
    {
        $request->validate([
            'id_paciente' => 'required|integer',
            'id_cama' => 'required|integer',
            'fecha' => 'required|date'
        ]);

        PacienteCama::create($request->all());
        return redirect()->route('paciente_camas.index')->with('success', 'Registro creado correctamente.');
    }

    // Mostrar formulario para editar
    public function edit(PacienteCama $pacienteCama)
{
    return view('paciente_camas.edit', compact('pacienteCama'));
}


    // Actualizar un registro existente
    public function update(Request $request, PacienteCama $pacienteCama)
    {
        $request->validate([
            'id_paciente' => 'required|integer',
            'id_cama' => 'required|integer',
            'fecha' => 'required|date'
        ]);

        $pacienteCama->update($request->all());
        return redirect()->route('paciente_camas.index')->with('success', 'Registro actualizado correctamente.');
    }

    // Eliminar un registro
    public function destroy(PacienteCama $pacienteCama)
    {
        $pacienteCama->delete();
        return redirect()->route('paciente_camas.index')->with('success', 'Registro eliminado correctamente.');
    }

    // Búsqueda por valores
    public function search(Request $request)
    {
        $valor = $request->get('valor');
        $pacienteCamas = PacienteCama::where('id_paciente', 'LIKE', "%$valor%")
            ->orWhere('id_cama', 'LIKE', "%$valor%")
            ->orWhere('fecha', 'LIKE', "%$valor%")
            ->get();

        return view('paciente_camas.search', compact('pacienteCamas'));
    }
}
