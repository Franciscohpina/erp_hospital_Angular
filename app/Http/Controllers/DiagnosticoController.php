<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Diagnostico;

class DiagnosticoController extends Controller
{
    public function index()
    {
        $diagnosticos = Diagnostico::all();
        return view('diagnosticos.index', compact('diagnosticos'));
    }

    public function create()
    {
        return view('diagnosticos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_diagnostico' => 'required|unique:diagnosticos,id_diagnostico',
            'descripcion' => 'required'
        ]);

        Diagnostico::create($request->all());
        return redirect()->route('diagnosticos.index')->with('success', 'Diagnóstico registrado correctamente.');
    }

    public function edit(Diagnostico $diagnostico)
    {
        return view('diagnosticos.edit', compact('diagnostico'));
    }

    public function update(Request $request, Diagnostico $diagnostico)
    {
        $request->validate([
            'id_diagnostico' => 'required|unique:diagnosticos,id_diagnostico,' . $diagnostico->id,
            'descripcion' => 'required'
        ]);

        $diagnostico->update($request->all());
        return redirect()->route('diagnosticos.index')->with('success', 'Diagnóstico actualizado correctamente.');
    }

    public function destroy(Diagnostico $diagnostico)
    {
        $diagnostico->delete();
        return redirect()->route('diagnosticos.index')->with('success', 'Diagnóstico eliminado correctamente.');
    }

    public function search(Request $request)
    {
        $valor = $request->get('valor');
        $diagnosticos = Diagnostico::where('id_diagnostico', 'LIKE', "%$valor%")
            ->orWhere('descripcion', 'LIKE', "%$valor%")
            ->get();

        return view('diagnosticos.search', compact('diagnosticos'));
    }
}
