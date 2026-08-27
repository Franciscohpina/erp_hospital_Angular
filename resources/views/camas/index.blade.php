<x-app-layout>
    <div class="container mt-4">
        <h2>Listado de Camas</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID Cama</th>
                    <th>ID Planta</th>
                    <th>Editar</th>
                    <th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($camas as $cama)
                <tr>
                    <td>{{ $cama->id_cama }}</td>
                    <td>{{ $cama->id_planta }}</td>
                    <td><a href="{{ route('camas.edit', $cama) }}" class="btn btn-outline-primary">Editar</a></td>
                    <td>
                        <form action="{{ route('camas.destroy', $cama) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('camas.create') }}" class="btn btn-success">Registrar nueva cama</a>
    </div>
</x-app-layout>
