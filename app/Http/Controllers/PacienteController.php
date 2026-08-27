<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paciente;
use Illuminate\Support\Facades\DB;

class PacienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        $pacientes=Paciente::get();

        return view('pacientes.index', ['pacientes' => $pacientes]);
    }

    /**
     * Show the form for creating a new resource.
     */
     public function create()
    {
        return view('pacientes.create');
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'min:2'],
            'apellido_pat' => ['required', 'min:2'],
            'apellido_mat' => ['required', 'min:2'],
            'nss' => ['required', 'min:2'],
            'fecha' => ['required', 'min:2'],
        ]);

       Paciente::create([
            'nombre' => $request->input('nombre'),
            'apellido_pat' => $request->input('apellido_pat'),
            'apellido_mat' => $request->input('apellido_mat'), 
            'nss' => $request->input('nss'),
            'fecha' => $request->input('fecha'),          
        ]);

        session()->flash('status', 'Paciente Registrado con exito');

        return to_route('pacientes.index');
    }

   
    public function show(string $id)
    {
        //
    }

    
    public function edit(Paciente $paciente)
    {
        return view('pacientes.edit', ['paciente' => $paciente]);
    }

    
    public function update(Request $request, $paciente)
    {
        $request->validate([
            'nombre' => ['required', 'min:2'],
            'apellido_pat' => ['required'],
            'apellido_mat' => ['required'],
            'nss' => ['required'],
            'fecha' => ['required'],
        ]);

        $paciente = Paciente::find($paciente);
        $paciente->nombre = $request->input('nombre');
        $paciente->apellido_pat = $request->input('apellido_pat');
        $paciente->apellido_mat = $request->input('apellido_mat');
        $paciente->nss = $request->input('nss');
        $paciente->fecha = $request->input('fecha');
        $paciente->updated_at = now();
        $paciente->save();

        return to_route('pacientes.index');
    }

   
    public function destroy(Paciente $paciente)
    {
        $paciente->delete();
        return to_route('pacientes.index');
    }

    public function search(Request $request)
    {
        $pacientes=[];

        if ($request->input('busqueda') == "nombre") {
            $pacientes = DB::table('pacientes')                
                ->where('pacientes.nombre', 'like', '%' . $request->input('nombre') . '%')
                ->orderBy('pacientes.apellido_pat', 'asc')
                ->orderBy('pacientes.apellido_mat', 'asc')
                ->orderBy('pacientes.nombre', 'asc')
                ->get();
        }
        if ($request->input('busqueda') == "paterno") {
            $pacientes = DB::table('pacientes')                
                ->where('pacientes.apellido_pat', 'like', '%' . $request->input('nombre') . '%')
                ->orderBy('pacientes.apellido_pat', 'asc')
                ->orderBy('pacientes.apellido_mat', 'asc')
                ->orderBy('pacientes.apellido_pat', 'asc')
                ->get();
        }

        if ($request->input('busqueda') == "materno") {
            $pacientes = DB::table('pacientes')                
                ->where('pacientes.apellido_pat', 'like', '%' . $request->input('nombre') . '%')
                ->orderBy('pacientes.apellido_pat', 'asc')
                ->orderBy('pacientes.apellido_mat', 'asc')
                ->orderBy('pacientes.apellido_pat', 'asc')
                ->get();
        }

        return view('pacientes.search', ['pacientes' => $pacientes]);
        
    }
}