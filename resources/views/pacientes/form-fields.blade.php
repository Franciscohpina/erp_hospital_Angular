<div class="form-floating mb-3">
    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre"  value="{{old('nombre',$paciente->nombre)}}" required>
    <label for="nombre">Nombre</label>
</div>
<div class="form-floating mb-3">
    <input type="text" class="form-control" id="apellido_pat" name="apellido_pat" placeholder="Nombre"  value="{{old('apellido_pat',$paciente->apellido_pat)}}" required>
    <label for="apellido_pat">Apellido Paterno</label>
</div>
<div class="form-floating mb-3">
    <input type="text" class="form-control" id="apellido_mat" name="apellido_mat" placeholder="Nombre"  value="{{old('apellido_mat',$paciente->apellido_mat)}}" required>
    <label for="apellido_mat">Apellido Materno</label>
</div>
<div class="form-floating mb-3">
    <input type="text" class="form-control" id="nss" name="nss" placeholder="Nombre"  value="{{old('nss',$paciente->nss)}}" required>
    <label for="nss">NSS</label>
</div>
<div class="form-floating mb-3">
    <input type="text" class="form-control" id="fecha" name="fecha" placeholder="Nombre"  value="{{old('fecha',$paciente->fecha)}}" required>
    <label for="fecha">Fecha</label>
</div>