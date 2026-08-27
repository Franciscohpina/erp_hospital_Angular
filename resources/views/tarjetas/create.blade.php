<x-app-layout>
    <br>
    <div class="major container" style="background-color:aqua;">
        <h2>Registrar Tarjeta</h2>
        <br>
        <form action="{{ route('tarjetas.store') }}" method="post">
            @csrf
            @include('tarjetas.form-fields')
            <div style="margin: 10px;">
                <button type="submit" class="btn btn-primary">Enviar</button>
                <a href="{{ route('tarjetas.index') }}" class="btn btn-secondary">Mostrar Tarjetas</a>
            </div>
        </form>
    </div>
</x-app-layout>
