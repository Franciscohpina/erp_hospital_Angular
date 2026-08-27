<x-app-layout>
    <br>
    <div class="container">
        <form action="{{ route('diagnosticos.search') }}" method="get">
            <div class="input-group mb-3">
                <input type="text" class="form-control" name="valor" placeholder="Buscar diagnóstico..." required>
                <button class="btn btn-outline-primary" type="submit">Buscar</button>
            </div>
        </form>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID Diagnóstico</th>
                    <th>Descripción</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($diagnosticos as $diagnostico)
                    <tr>
                        <td>{{ $diagnostico->id_diagnostico }}</td>
                        <td>{{ $diagnostico->descripcion }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
