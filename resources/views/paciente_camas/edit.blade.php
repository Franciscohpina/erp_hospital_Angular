<x-app-layout>
    <br>
    <div class="major container">
        <h2>Editar Asignación Paciente - Cama</h2>
        <form action="{{ route('paciente_camas.update', $pacienteCama) }}" method="post">
            @csrf @method('PATCH')
            @include('paciente_camas.form-fields')
            <div style="margin: 10px;">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('paciente_camas.index') }}" class="btn btn-outline-secondary">Regresar</a>
            </div>
        </form>
    </div>
</x-app-layout>
