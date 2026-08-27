<x-app-layout>
<br>
    <div class="major container">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Apellido Paterno</th>
                        <th>Apellido Materno</th>
                        <th>Nombre</th>
                        <th>NSS</th>
                        <th>Fecha</th>
                        <th>Editar</th>
                        <th>Eliminar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pacientes as $paciente)
                        <tr>
                            <td>{{ $paciente->apellido_pat }}</td>
                            <td>{{ $paciente->apellido_mat }}</td>
                            <td>{{ $paciente->nombre }}</td>
                            <td>{{ $paciente->nss }}</td>
                            <td>{{ $paciente->fecha }}</td>
                            <td>
                                <a href="{{ route('pacientes.edit', $paciente) }}"
                                class="btn btn-outline-primary">Editar</a>
                            </td>
                            <td>

                                <form action="{{ route('pacientes.destroy', $paciente) }}" method="post">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="btn btn-outline-danger">Eliminar</button>
                                </form>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <a href="{{ route('pacientes.create') }}" class="btn btn-secondary">Registrar Pacientes</a>
    </div>
</x-app-layout>
