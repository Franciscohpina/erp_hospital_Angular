<x-app-layout>
    <br>
    <div class="major container">
        <h2>Editar Consulta</h2>
        <form action="{{ route('consultas.update', $consulta) }}" method="post">
            @csrf @method('PATCH')
            @include('consultas.form-fields')
            <div style="margin: 10px;">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('consultas.index') }}" class="btn btn-outline-secondary">Regresar</a>
            </div>
        </form>
    </div>
</x-app-layout>
