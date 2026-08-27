<div class="form-floating mb-3">
    <input type="text" class="form-control" name="id_cama" id="id_cama" placeholder="ID de la cama"
        value="{{ old('id_cama', $cama->id_cama) }}" required>
    <label for="id_cama">ID de la Cama</label>
</div>

<div class="form-floating mb-3">
    <input type="text" class="form-control" name="id_planta" id="id_planta" placeholder="ID de la planta"
        value="{{ old('id_planta', $cama->id_planta) }}" required>
    <label for="id_planta">ID de la Planta</label>
</div>
