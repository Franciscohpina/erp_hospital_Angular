<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\CamaController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\DiagnosticoController;
use App\Http\Controllers\PacienteCamaController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\PlantaController;
use App\Http\Controllers\TarjetaController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::view('/', 'welcome')->name('welcome');
Route::view('/nosotros', 'nosotros')->name('nosotros');
Route::view('/servicios', 'servicios')->name('servicios');


Route::middleware('auth')->group(function () {
    Route::get('/medicos', [MedicoController::class, 'index'])->name('medicos.index');
    Route::get('/medicos/create', [MedicoController::class, 'create'])->name('medicos.create');
    Route::post('/medicos/store', [MedicoController::class, 'store'])->name('medicos.store');
    Route::get('/medicos/edit/{medico}', [MedicoController::class, 'edit'])->name('medicos.edit');
    Route::patch('/medicos/update/{medico}', [MedicoController::class, 'update'])->name('medicos.update');
    Route::delete('/medicos/{medico}', [MedicoController::class, 'destroy'])->name('medicos.destroy');
    Route::get('/medicos/search', [MedicoController::class, 'search'])->name('medicos.search');
});

    Route::get('/pacientes', [PacienteController::class, 'index'])->name('pacientes.index');
    Route::get('/pacientes/create', [PacienteController::class, 'create'])->name('pacientes.create');
    Route::post('/pacientes/store', [PacienteController::class, 'store'])->name('pacientes.store');
    Route::get('/pacientes/edit/{paciente}', [PacienteController::class, 'edit'])->name('pacientes.edit');
    Route::patch('/pacientes/update/{paciente}', [PacienteController::class, 'update'])->name('pacientes.update');
    Route::delete('/pacientes/{paciente}', [PacienteController::class, 'destroy'])->name('pacientes.destroy');
    Route::get('/pacientes/search', [PacienteController::class, 'search'])->name('pacientes.search');

    Route::get('/diagnostico', [DiagnosticoController::class, 'index'])->name('diagnostico.index');
    Route::get('/diagnostico/create', [DiagnosticoController::class, 'create'])->name('diagnostico.create');
    Route::post('/diagnostico/store', [DiagnosticoController::class, 'store'])->name('diagnostico.store');
    Route::get('/diagnostico/edit/{diagnostico}', [DiagnosticoController::class, 'edit'])->name('diagnostico.edit');
    Route::patch('/diagnostico/update/{diagnostico}', [DiagnosticoController::class, 'update'])->name('diagnostico.update');
    Route::delete('/diagnostico/{diagnostico}', [DiagnosticoController::class, 'destroy'])->name('diagnostico.destroy');
    Route::get('/diagnostico/search', [DiagnosticoController::class, 'search'])->name('diagnostico.search');
    Route::resource('diagnosticos', DiagnosticoController::class);
    Route::get('diagnosticos/search', [DiagnosticoController::class, 'search'])->name('diagnosticos.search');

    Route::get('/consulta', [ConsultaController::class, 'index'])->name('consulta.index');
    Route::get('/consulta/create', [ConsultaController::class, 'create'])->name('consulta.create');
    Route::post('/consulta/store', [ConsultaController::class, 'store'])->name('consulta.store');
    Route::get('/consulta/edit/{consulta}', [ConsultaController::class, 'edit'])->name('consulta.edit');
    Route::patch('/consulta/update/{consulta}', [ConsultaController::class, 'update'])->name('consulta.update');
    Route::delete('/consulta/{consulta}', [ConsultaController::class, 'destroy'])->name('consulta.destroy');
    Route::get('/consulta/search', [ConsultaController::class, 'search'])->name('consulta.search');
    Route::resource('consultas', ConsultaController::class);
    Route::get('consultas-search', [ConsultaController::class, 'search'])->name('consultas.search');

    Route::get('/paciente_cama', [PacienteCamaController::class, 'index'])->name('paciente_cama.index');
    Route::get('/paciente_cama/create', [PacienteCamaController::class, 'create'])->name('paciente_cama.create');
    Route::post('/paciente_cama/store', [PacienteCamaController::class, 'store'])->name('paciente_cama.store');
    Route::get('/paciente_cama/edit/{paciente_cama}', [PacienteCamaController::class, 'edit'])->name('paciente_cama.edit');
    Route::patch('/paciente_cama/update/{paciente_cama}', [PacienteCamaController::class, 'update'])->name('paciente_cama.update');
    Route::delete('/paciente_cama/{paciente_cama}', [PacienteCamaController::class, 'destroy'])->name('paciente_cama.destroy');
    Route::get('/paciente_cama/search', [PacienteCamaController::class, 'search'])->name('paciente_cama.search');
    Route::resource('paciente_camas', PacienteCamaController::class);
    Route::get('paciente_camas/search', [PacienteCamaController::class, 'search'])->name('paciente_camas.search');


    Route::get('/cama', [CamaController::class, 'index'])->name('cama.index');
    Route::get('/cama/create', [CamaController::class, 'create'])->name('cama.create');
    Route::post('/cama/store', [CamaController::class, 'store'])->name('cama.store');
    Route::get('/cama/edit/{paciente_cama}', [CamaController::class, 'edit'])->name('cama.edit');
    Route::patch('/cama/update/{paciente_cama}', [CamaController::class, 'update'])->name('cama.update');
    Route::delete('/cama/{paciente_cama}', [CamaController::class, 'destroy'])->name('cama.destroy');
    Route::get('/cama/search', [CamaController::class, 'search'])->name('cama.search');
    Route::resource('camas', CamaController::class);
    Route::get('camas/search', [CamaController::class, 'search'])->name('camas.search');


    Route::resource('tarjetas', TarjetaController::class);
    Route::get('/tarjeta', [TarjetaController::class, 'index'])->name('tarjeta.index');
    Route::post('/tarjeta/entrada', [TarjetaController::class, 'registrarEntrada'])->name('tarjeta.entrada');
    Route::post('/tarjeta/salida', [TarjetaController::class, 'registrarSalida'])->name('tarjeta.salida');


    Route::get('/planta', [PlantaController::class, 'index'])->name('planta.index');
    Route::get('/planta', [PlantaController::class, 'index'])->name('planta.index');
    Route::get('/planta/create', [PlantaController::class, 'create'])->name('planta.create');
    Route::post('/planta/store', [PlantaController::class, 'store'])->name('planta.store');
    Route::get('/planta/edit/{planta}', [PlantaController::class, 'edit'])->name('planta.edit');
    Route::patch('/planta/update/{planta}', [PlantaController::class, 'update'])->name('planta.update');
    Route::delete('/planta/{planta}', [PlantaController::class, 'destroy'])->name('planta.destroy');
    Route::get('/planta/search', [PlantaController::class, 'search'])->name('planta.search');
    Route::resource('plantas', PlantaController::class);
    Route::get('plantas/search', [PlantaController::class, 'search'])->name('plantas.search');
