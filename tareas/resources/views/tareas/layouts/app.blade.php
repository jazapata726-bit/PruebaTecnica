<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Mis Tareas')</title>
    <link rel="stylesheet" href="{{ asset('css/tareas.css') }}">
    <script src="{{ asset('js/tareas.js') }}" defer></script>
</head>
<body>
    <header class="cabecera">
        <div class="ancho fila">
            <a class="marca" href="{{ route('tareas.index') }}">
                <span class="logo" aria-hidden="true">✓</span>Mis Tareas
            </a>
            <time class="fecha" datetime="{{ today()->toDateString() }}">
                <span class="calendario" aria-hidden="true"></span>
                {{ ucfirst(today()->translatedFormat('l, j \d\e F')) }}
            </time>
        </div>
    </header>
    <main class="ancho">
        @if (session('success'))
            <p class="aviso" role="status"><span aria-hidden="true">✓</span> {{ session('success') }}</p>
        @endif
        @yield('contenido')
    </main>
</body>
</html>
