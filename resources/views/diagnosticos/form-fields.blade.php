<div class="form-floating mb-3">
    <input type="text" class="form-control" name="id_diagnostico" placeholder="ID Diagnóstico" value="{{ old('id_diagnostico', $diagnostico->id_diagnostico ?? '') }}" required>
    <label>ID Diagnóstico</label>
</div>

<div class="form-floating mb-3">
    <textarea class="form-control" name="descripcion" placeholder="Descripción" required>{{ old('descripcion', $diagnostico->descripcion ?? '') }}</textarea>
    <label>Descripción</label>
</div>
