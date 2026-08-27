<x-app-layout>
    <br>
    <div class="major container">
        <h2>Lista de Plantas</h2>
        <a href="{{ route('plantas.create') }}" class="btn btn-success mb-3">Registrar Nueva Planta</a>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID Planta</th>
                    <th>Nombre</th>
                    <th>Editar</th>
                    <th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($plantas as $planta)
                    <tr>
                        <td>{{ $planta->id_planta }}</td>
                        <td>{{ $planta->nombre }}</td>
                        <td><a href="{{ route('plantas.edit', $planta) }}" class="btn btn-outline-primary">Editar</a></td>
                        <td>
                            <form action="{{ route('plantas.destroy', $planta) }}" method="POST">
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
