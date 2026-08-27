<x-app-layout>
    <br>
    <div class="major container">
        <h2>Registrar Paciente en Cama</h2>
        <br>
        <form action="{{ route('paciente_camas.store') }}" method="POST">
            @csrf
            @include('paciente_camas.form-fields')
            <div style="margin: 10px;">
                <button type="submit" class="btn btn-primary">Registrar</button>
                <a href="{{ route('paciente_camas.index') }}" class="btn btn-secondary">Regresar</a>
            </div>
        </form>
    </div>
</x-app-layout>