<div class="form-floating mb-3">
    <input type="text" class="form-control" id="id_tarjeta" name="id_tarjeta" placeholder="ID Tarjeta" value="{{ old('id_tarjeta', $tarjeta->id_tarjeta ?? '') }}" required>
    <label for="id_tarjeta">ID Tarjeta</label>
</div>

<div class="form-floating mb-3">
    <input type="number" class="form-control" id="id_paciente" name="id_paciente" placeholder="ID Paciente" value="{{ old('id_paciente', $tarjeta->id_paciente ?? '') }}" required>
    <label for="id_paciente">ID Paciente</label>
</div>

<div class="form-floating mb-3">
    <input type="datetime-local" class="form-control" id="hora_entrada" name="hora_entrada" placeholder="Hora Entrada" value="{{ old('hora_entrada', isset($tarjeta->hora_entrada) ? \Carbon\Carbon::parse($tarjeta->hora_entrada)->format('Y-m-d\TH:i') : '') }}">
    <label for="hora_entrada">Hora Entrada </label>
</div>

<div class="form-floating mb-3">
    <input type="datetime-local" class="form-control" id="hora_salida" name="hora_salida" placeholder="Hora Salida" value="{{ old('hora_salida', isset($tarjeta->hora_salida) ? \Carbon\Carbon::parse($tarjeta->hora_salida)->format('Y-m-d\TH:i') : '') }}">
    <label for="hora_salida">Hora Salida</label>
</div>
