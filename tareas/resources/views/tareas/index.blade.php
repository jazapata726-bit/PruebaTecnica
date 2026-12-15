@extends('tareas.layouts.app')

@section('contenido')
    @php
        $total = $tareas->count();
        $completadas = $tareas->where('completada', true)->count();
    @endphp

    <h1 class="solo-lectura">Lista de tareas</h1>
    @if ($total)
        <div class="herramientas fila">
            <div class="filtros" role="group" aria-label="Filtrar tareas" hidden>
                <button type="button" data-filtro="todas" aria-pressed="true">Todas <span>{{ $total }}</span></button>
                <button type="button" data-filtro="pendiente" aria-pressed="false">Pendientes <span>{{ $total - $completadas }}</span></button>
                <button type="button" data-filtro="completada" aria-pressed="false">Completadas <span>{{ $completadas }}</span></button>
            </div>
            <a class="boton" href="{{ route('tareas.create') }}"><span aria-hidden="true">+</span> Nueva tarea</a>
        </div>
        <section class="panel" aria-label="Tareas">
            <ul class="lista">
                @foreach ($tareas as $tarea)
                    <li class="tarea {{ $tarea->completada ? 'hecha' : '' }}"
                        data-estado="{{ $tarea->completada ? 'completada' : 'pendiente' }}">
                        <form method="POST" action="{{ route('tareas.toggle', $tarea->id) }}">
                            @csrf
                            @method('PATCH')
                            <button class="casilla" type="submit"
                                    aria-label="{{ $tarea->completada ? 'Desmarcar' : 'Marcar' }} como completada: {{ $tarea->titulo }}"
                                    title="{{ $tarea->completada ? 'Desmarcar' : 'Marcar como completada' }}">
                                @if ($tarea->completada)<span aria-hidden="true">✓</span>@endif
                            </button>
                        </form>
                        <div class="detalle">
                            <h2>{{ $tarea->titulo }}</h2>
                            @if (filled($tarea->descripcion))
                                <p>{{ $tarea->descripcion }}</p>
                            @endif
                            <div class="datos">
                                <span class="prioridad {{ $tarea->prioridad }}">{{ ucfirst($tarea->prioridad) }}</span>
                                @if ($tarea->fecha_limite)
                                    <time datetime="{{ $tarea->fecha_limite->toDateString() }}" class="fecha">
                                        <span class="calendario" aria-hidden="true"></span>
                                        <span class="solo-lectura">Fecha límite:</span>
                                        {{ $tarea->fecha_limite->format('d/m/Y') }}
                                    </time>
                                @else
                                    <span>Sin fecha límite</span>
                                @endif
                            </div>
                        </div>
                        <div class="acciones">
                            <a class="editar" href="{{ route('tareas.edit', $tarea->id) }}">Editar</a>
                            <form method="POST" action="{{ route('tareas.destroy', $tarea->id) }}" data-eliminar>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="eliminar" disabled>Eliminar</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
            <p class="sin-resultados" role="status" hidden></p>
        </section>
        <noscript>Activa JavaScript para confirmar la eliminación de tareas.</noscript>
    @else
        <section class="panel vacio">
            <div class="ilustracion" aria-hidden="true">
                <div class="papel"><i></i><i></i><i></i></div>
                <span>✓</span>
            </div>
            <h2>No tienes tareas todavía</h2>
            <p>Crea tu primera tarea y asígnale una prioridad.</p>
            <a class="boton" href="{{ route('tareas.create') }}"><span aria-hidden="true">+</span> Nueva tarea</a>
        </section>
    @endif
@endsection
