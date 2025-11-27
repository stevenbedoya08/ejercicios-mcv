<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tareas</title>
    <style>
        .completed { text-decoration: line-through; color: gray; }
        body { font-family: Arial; }
        ul { padding-left: 15px; }
        li { margin-bottom: 5px; }
    </style>
</head>
<body>

<a href="/">Volver</a>

<h2>Lista de Tareas</h2>

<form action="{{ route('tasks.store') }}" method="POST">
    @csrf
    <input type="text" name="description" placeholder="Nueva tarea..." required>
    <button>Agregar</button>
</form>

<ul>
@foreach ($tasks as $task)
    <li>
        <span class="{{ $task->is_completed ? 'completed' : '' }}">
            {{ $task->description }}
        </span>

        <form action="{{ route('tasks.toggle', $task) }}" method="POST" style="display:inline;">
            @csrf
            @method('PATCH')
            <button>{{ $task->is_completed ? 'Deshacer' : 'Completar' }}</button>
        </form>

        <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button>Eliminar</button>
        </form>
    </li>
@endforeach
</ul>

</body>
</html>
