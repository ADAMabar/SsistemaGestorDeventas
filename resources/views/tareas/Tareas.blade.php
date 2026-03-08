<!DOCTYPE html>
<html>
<head>
    <title>Mis Tareas</title>
</head>
<body>
    <h1>Mi lista de tareas</h1>

    @foreach ($tareas as $tarea)
        <p>{{ $tarea }}</p>
    @endforeach
</body>
</html>