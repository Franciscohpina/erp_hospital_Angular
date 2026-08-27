<x-app-layout>
    <br>
    <div class="major container">
        <h2>Registrar Planta</h2>
        <form action="{{ route('plantas.store') }}" method="POST">
            @csrf
            @include('planta.form-fields')
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Registrar</button>
                <a href="{{ route('plantas.index') }}" class="btn btn-secondary">Regresar</a>
            </div>
        </form>
    </div>
</x-app-layout>
