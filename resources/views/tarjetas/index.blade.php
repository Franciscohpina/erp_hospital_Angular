<x-app-layout>
    <br>
    <div class="major container">
        <h2>Listado de Tarjetas</h2>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID Tarjeta</th>
                        <th>ID Paciente</th>
                        <th>Hora Entrada</th>
                        <th>Hora Salida</th>
                        <th>Editar</th>
                        <th>Eliminar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tarjetas as $tarjeta)
                        <tr>
                            <td>{{ $tarjeta->id_tarjeta }}</td>
                            <td>{{ $tarjeta->id_paciente }}</td>
                            <td>{{ $tarjeta->hora_entrada }}</td>
                            <td>{{ $tarjeta->hora_salida }}</td>
                            <td><a href="{{ route('tarjetas.edit', $tarjeta) }}" class="btn btn-outline-primary">Editar</a></td>
                            <td>
                                <form action="{{ route('tarjetas.destroy', $tarjeta) }}" method="post">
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
        <a href="{{ route('tarjetas.create') }}" class="btn btn-secondary">Registrar Tarjeta</a>
    </div>
</x-app-layout>
