<!DOCTYPE html>
<html>
<head>
    <title>Nueva Tarea</title>
</head>
<body>
    <h1>Nueva Tarea</h1>

    {{-- Aquí se muestran los errores --}}
    @if ($errors->any())
        <div style="color:red">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="/tareas" method="POST">
        @csrf
        <input type="text" name="titulo" placeholder="Nombre de la tarea" value="{{ old('titulo') }}">
        <button type="submit">Guardar</button>
    </form>

    <a href="/tareas">Volver</a>
</body>
</html>