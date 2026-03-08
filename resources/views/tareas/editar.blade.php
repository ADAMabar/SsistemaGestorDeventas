<!DOCTYPE html>
<html>
<head>
    <title>Editar Tarea</title>
</head>
<body>
    <h1>Editar Tarea</h1>

    <form action="/tareas/{{ $tarea->id }}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="titulo" value="{{ $tarea->titulo }}">
        <button type="submit">Actualizar</button>
    </form>

    <a href="/tareas">Volver</a>
</body>
</html>