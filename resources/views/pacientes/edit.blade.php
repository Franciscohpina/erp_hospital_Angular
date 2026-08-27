<x-app-layout>
    <br>
    <div class="major container">
        <h2>Editar Paciente</h2>
        <form action="{{ route('pacientes.update', $paciente) }}" method="post">
            @csrf @method('PATCH')
            @include('pacientes.form-fields')
            <div style="margin: 10px;">
                <button type="submit" class="btn btn-primary">Enviar</button>
                <a href="{{ route('pacientes.index') }}" class="btn btn-outline-secondary">Regresar</a>
            </div>
        </form>
    </div>
</x-app-layout>
