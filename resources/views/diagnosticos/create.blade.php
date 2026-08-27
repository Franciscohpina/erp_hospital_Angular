<x-app-layout>
    <br>
    <div class="major container" style="background-color:#e8f5e9;">
        <h2>Registrar Diagnóstico</h2>
        <form action="{{ route('diagnosticos.store') }}" method="post">
            @csrf
            @include('diagnosticos.form-fields')
            <div style="margin: 10px;">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('diagnosticos.index') }}" class="btn btn-secondary">Ver Diagnósticos</a>
            </div>
        </form>
    </div>
</x-app-layout>
