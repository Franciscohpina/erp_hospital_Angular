<x-app-layout>
    <br>
    <div class="major container">
        <h2>Buscar Plantas</h2>
        <form action="{{ route('plantas.search') }}" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="valor" class="form-control" placeholder="Buscar por ID o Nombre" required>
                <button class="btn btn-primary" type="submit">Buscar</button>
            </div>
        </form>

        @if(isset($plantas) && count($plantas) > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID Planta</th>
                        <th>Nombre</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($plantas as $planta)
                        <tr>
                            <td>{{ $planta->id_planta }}</td>
                            <td>{{ $planta->nombre }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @elseif(isset($plantas))
            <p>No se encontraron resultados.</p>
        @endif
    </div>
</x-app-layout>
