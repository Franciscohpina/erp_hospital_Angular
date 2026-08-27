<x-app-layout>
    <br>
    <div class="major container">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID Diagnóstico</th>
                        <th>Descripción</th>
                        <th>Editar</th>
                        <th>Eliminar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($diagnosticos as $diagnostico)
                        <tr>
                            <td>{{ $diagnostico->id_diagnostico }}</td>
                            <td>{{ $diagnostico->descripcion }}</td>
                            <td>
                                <a href="{{ route('diagnosticos.edit', $diagnostico) }}" class="btn btn-outline-primary">Editar</a>
                            </td>
                            <td>
                                <form action="{{ route('diagnosticos.destroy', $diagnostico) }}" method="post">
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
        <a href="{{ route('diagnosticos.create') }}" class="btn btn-secondary">Registrar Diagnóstico</a>
    </div>
</x-app-layout>
