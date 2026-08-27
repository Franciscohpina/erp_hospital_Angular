<x-app-layout>
    <br>
    <div class="major container">
        <h2>Editar Planta</h2>
        <form action="{{ route('plantas.update', $planta) }}" method="POST">
            @csrf @method('PATCH')
            @include('planta.form-fields')
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('plantas.index') }}" class="btn btn-outline-secondary">Regresar</a>
            </div>
        </form>
    </div>
</x-app-layout>
