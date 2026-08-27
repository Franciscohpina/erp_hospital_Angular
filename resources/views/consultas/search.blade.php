<x-app-layout>
    <br>
    <div class="container">
        <form action="{{ route('consultas.search') }}" method="get">
            <div class="input-group mb-3">
                <input type="text" class="form-control" name="valor" placeholder="Buscar..." required>
                <select class="form-select" name="busqueda" required>
                    <option value="id_paciente" selected>ID Paciente</option>
                    <option value="id_medico">ID Médico</option>
                    <option value="id_diagnostico">ID Diagnóstico</option>
                </select>
                <button class="btn btn-outline-primary" type="submit">Buscar</button>
            </div>
        </form>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID Paciente</th>
                    <th>ID Médico</th>
                    <th>ID Diagnóstico</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($consultas as $consulta)
                    <tr>
                        <td>{{ $consulta->id_paciente }}</td>
                        <td>{{ $consulta->id_medico }}</td>
                        <td>{{ $consulta->id_diagnostico }}</td>
                        <td>{{ $consulta->fecha }}</td>
                        <td>{{ $consulta->hora }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
