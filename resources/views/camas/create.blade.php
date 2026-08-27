<x-app-layout>
    <div class="container mt-4">
        <h2>Registrar Cama</h2>
        <form action="{{ route('camas.store') }}" method="POST">
            @csrf
            @include('camas.form-fields')
            <button type="submit" class="btn btn-primary mt-2">Guardar</button>
            <a href="{{ route('camas.index') }}" class="btn btn-secondary mt-2">Mostrar camas</a>
        </form>
    </div>
</x-app-layout>
