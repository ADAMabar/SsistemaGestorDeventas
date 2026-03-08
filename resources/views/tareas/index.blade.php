<!DOCTYPE html>
<html>
<head>
    <title>Mis Tareas</title>
</head>
<body>
    <h1>Lista de Tareas</h1>
    <a href="/tareas/crear">+ Nueva tarea</a>

    @foreach ($tareas as $tarea)
        <div>
            <p>{{ $tarea->titulo }}</p>
            <a href="/tareas/{{ $tarea->id }}/editar">Editar</a>

            <form action="/tareas/{{ $tarea->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </div>
    @endforeach
</body>
</html>