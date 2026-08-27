<div class="form-floating mb-3">
    <input type="number" class="form-control" id="id_planta" name="id_planta" placeholder="ID Planta" value="{{ old('id_planta', $planta->id_planta ?? '') }}" required>
    <label for="id_planta">ID Planta</label>
</div>

<div class="form-floating mb-3">
    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre" value="{{ old('nombre', $planta->nombre ?? '') }}" required>
    <label for="nombre">Nombre</label>
</div>
