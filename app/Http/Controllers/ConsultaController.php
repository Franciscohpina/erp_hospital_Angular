<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consulta;

class ConsultaController extends Controller
{
    public function index()
    {
        $consultas = Consulta::all();
        return view('consultas.index', compact('consultas'));
    }

    public function create()
    {
        return view('consultas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_paciente' => 'required',
            'id_medico' => 'required',
            'id_diagnostico' => 'required',
            'fecha' => 'required|date',
            'hora' => 'required'
        ]);

        Consulta::create($request->all());

        return redirect()->route('consultas.index')->with('success', 'Consulta registrada correctamente.');
    }

    public function edit(Consulta $consulta)
    {
        return view('consultas.edit', compact('consulta'));
    }

    public function update(Request $request, Consulta $consulta)
    {
        $request->validate([
            'id_paciente' => 'required',
            'id_medico' => 'required',
            'id_diagnostico' => 'required',
            'fecha' => 'required|date',
            'hora' => 'required'
        ]);

        $consulta->update($request->all());

        return redirect()->route('consultas.index')->with('success', 'Consulta actualizada correctamente.');
    }

    public function destroy(Consulta $consulta)
    {
        $consulta->delete();
        return redirect()->route('consultas.index')->with('success', 'Consulta eliminada correctamente.');
    }

    public function search(Request $request)
    {
        $campo = $request->input('busqueda');
        $valor = $request->input('valor');

        $consultas = Consulta::where($campo, 'LIKE', "%$valor%")->get();

        return view('consultas.search', compact('consultas'));
    }
}
