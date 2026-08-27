<x-app-layout>
    <br>
    <div class="major container">
        <h2>Lista de Pacientes en Camas</h2>
        <a href="{{ route('paciente_camas.create') }}" class="btn btn-success mb-3">Registrar Nuevo</a>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID Paciente</th>
                    <th>ID Cama</th>
                    <th>Fecha</th>
                    <th>Editar</th>
                    <th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pacienteCamas as $pacienteCama)
                    <tr>
                        <td>{{ $pacienteCama->id_paciente }}</td>
                        <td>{{ $pacienteCama->id_cama }}</td>
                        <td>{{ $pacienteCama->fecha }}</td>
                        <td>
                            <a href="{{ route('paciente_camas.edit', $pacienteCama) }}" class="btn btn-outline-primary">Editar</a>
                        </td>
                        <td>
                            <form action="{{ route('paciente_camas.destroy', $pacienteCama) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>