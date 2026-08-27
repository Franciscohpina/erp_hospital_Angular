<x-app-layout>
    <div class="container mt-4">
        <h2>Editar Cama</h2>
        <form action="{{ route('camas.update', $cama) }}" method="POST">
            @csrf @method('PATCH')
            @include('camas.form-fields')
            <button type="submit" class="btn btn-primary mt-2">Actualizar</button>
            <a href="{{ route('camas.index') }}" class="btn btn-secondary mt-2">Regresar</a>
        </form>
    </div>
</x-app-layout>
