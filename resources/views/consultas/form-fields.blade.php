<div class="form-floating mb-3">
    <input type="text" class="form-control" name="id_paciente" placeholder="ID Paciente" value="{{ old('id_paciente', $consulta->id_paciente ?? '') }}" required>
    <label>ID Paciente</label>
</div>

<div class="form-floating mb-3">
    <input type="text" class="form-control" name="id_medico" placeholder="ID Médico" value="{{ old('id_medico', $consulta->id_medico ?? '') }}" required>
    <label>ID Médico</label>
</div>

<div class="form-floating mb-3">
    <input type="text" class="form-control" name="id_diagnostico" placeholder="ID Diagnóstico" value="{{ old('id_diagnostico', $consulta->id_diagnostico ?? '') }}" required>
    <label>ID Diagnóstico</label>
</div>

<div class="form-floating mb-3">
    <input type="date" class="form-control" name="fecha" value="{{ old('fecha', $consulta->fecha ?? '') }}" required>
    <label>Fecha</label>
</div>

<div class="form-floating mb-3">
    <input type="time" class="form-control" name="hora" value="{{ old('hora', $consulta->hora ?? '') }}" required>
    <label>Hora</label>
</div>
