<x-app-layout>
    <br>
    <div class="container">
        <form action="{{ route('pacientes.search') }}" method="get">
            <div class="input-group mb-3">
                <button class="btn btn-outline-secondary" type="submit">Buscar por</button>
                <input id="nombre" name="nombre" type="text" class="form-control"
                    aria-label="Text input with segmented dropdown button" placeholder=" " required>
                <select class="form-select" id="busqueda" name="busqueda" required>
                    <option value="paterno" selected>Apellido Paterno</option>
                    <option value="materno">Apellido Materno</option>
                    <option value="nombre">Nombre</option>
                    <option value="nss">NSS</option>
                    <option value="fecha">Fecha</option>
                </select>

            </div>
        </form>

        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Apellido Paterno</th>
                    <th scope="col">Apellido Materno</th>
                    <th scope="col">NSS</th>
                    <th scope="col">Fecha</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pacientes as $paciente)
                    <tr>
                        <th scope="row">1</th>
                        <td>{{ $paciente->nombre }}</td>
                        <td>{{ $paciente->apellido_pat }}</td>
                        <td>{{ $paciente->apellido_mat }}</td>
                        <td>{{ $paciente->nss }}</td>
                        <td>{{ $paciente->fecha }}</td>
                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>
</x-app-layout>
