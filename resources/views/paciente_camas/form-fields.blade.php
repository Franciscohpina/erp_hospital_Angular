<div class="form-floating mb-3">
    <input type="number" class="form-control" id="id_paciente" name="id_paciente" placeholder="ID Paciente" value="{{ old('id_paciente', $pacienteCama->id_paciente ?? '') }}" required>
    <label for="id_paciente">ID Paciente</label>
</div>
<div class="form-floating mb-3">
    <input type="number" class="form-control" id="id_cama" name="id_cama" placeholder="ID Cama" value="{{ old('id_cama', $pacienteCama->id_cama ?? '') }}" required>
    <label for="id_cama">ID Cama</label>
</div>
<div class="form-floating mb-3">
    <input type="date" class="form-control" id="fecha" name="fecha" placeholder="Fecha" value="{{ old('fecha', $pacienteCama->fecha ?? '') }}" required>
    <label for="fecha">Fecha</label>
</div>