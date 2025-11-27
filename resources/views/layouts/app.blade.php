 <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Taller Laravel')</title>
</head>
<body>

<p>
    <a href="{{ url('/') }}">Inicio</a> |
    <a href="{{ url('/tasks') }}">Tareas</a> |
    <a href="{{ url('/surveys') }}">Encuestas</a>
</p>

<hr>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

@yield('content')

<hr>

<p style="font-size: 12px;">
    Desarrollado en Laravel
</p>

</body>
</html>
