<x-app-layout>
    <div class="container mt-4">
        <h2>Buscar Cama</h2>
        <form action="{{ route('camas.search') }}" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="busqueda" class="form-control" placeholder="Buscar por ID cama o planta" required>
                <button class="btn btn-primary" type="submit">Buscar</button>
            </div>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID Cama</th>
                    <th>ID Planta</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($camas as $cama)
                <tr>
                    <td>{{ $cama->id_cama }}</td>
                    <td>{{ $cama->id_planta }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
