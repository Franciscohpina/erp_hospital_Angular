<x-app-layout>
    <br>
    <div class="major container">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID Paciente</th>
                        <th>ID Médico</th>
                        <th>ID Diagnóstico</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Editar</th>
                        <th>Eliminar</th>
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
                            <td>
                                <a href="{{ route('consultas.edit', $consulta) }}" class="btn btn-outline-primary">Editar</a>
                            </td>
                            <td>
                                <form action="{{ route('consultas.destroy', $consulta) }}" method="post">
                                    @csrf @method('delete')
                                    <button type="submit" class="btn btn-outline-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <a href="{{ route('consultas.create') }}" class="btn btn-secondary">Registrar Consulta</a>
    </div>
</x-app-layout>
