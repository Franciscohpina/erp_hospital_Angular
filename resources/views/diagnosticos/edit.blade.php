<x-app-layout>
    <br>
    <div class="major container">
        <h2>Editar Diagnóstico</h2>
        <form action="{{ route('diagnosticos.update', $diagnostico) }}" method="post">
            @csrf @method('PATCH')
            @include('diagnosticos.form-fields')
            <div style="margin: 10px;">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('diagnosticos.index') }}" class="btn btn-outline-secondary">Regresar</a>
            </div>
        </form>
    </div>
</x-app-layout>
