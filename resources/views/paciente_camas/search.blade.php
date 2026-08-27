<x-app-layout>
    <br>
    <div class="major container">
        <h2>Buscar Pacientes en Camas</h2>
        <form action="{{ route('paciente_camas.search') }}" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="valor" class="form-control" placeholder="Buscar por ID Paciente, ID Cama o Fecha" required>
                <button class="btn btn-primary" type="submit">Buscar</button>
            </div>
        </form>

        @if(isset($pacienteCamas) && count($pacienteCamas) > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID Paciente</th>
                        <th>ID Cama</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pacienteCamas as $pacienteCama)
                        <tr>
                            <td>{{ $pacienteCama->id_paciente }}</td>
                            <td>{{ $pacienteCama->id_cama }}</td>
                            <td>{{ $pacienteCama->fecha }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @elseif(isset($pacienteCamas))
            <p>No se encontraron resultados.</p>
        @endif

    </div>
</x-app-layout>
