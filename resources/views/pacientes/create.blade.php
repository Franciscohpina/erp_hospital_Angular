<x-app-layout>
    <br>
    <div class="major container" style="background-color:aqua;">
        <h2>Registrar Paciente</h2>
        <br>
        <form action="{{ route('pacientes.store') }}" method="post">
            @csrf

            @php
                $paciente = new \App\Models\Paciente(); // 👈
            @endphp

            @include('pacientes.form-fields')

            <div style="margin: 10px;">
                <button type="submit" class="btn btn-primary">Enviar</button>
                <a href="{{ route('pacientes.index') }}" class="btn btn-secondary">Mostrar Pacientes</a>
            </div>
        </form>
    </div>
</x-app-layout>