@php
    // Si alguien envía un arreglo en lugar de texto, no se imprime en la vista.
    $texto = static fn ($valor) => is_string($valor) ? $valor : '';
    $titulo = $texto(old('titulo', $tarea?->titulo));
    $descripcion = $texto(old('descripcion', $tarea?->descripcion));
    $prioridad = $texto(old('prioridad', $tarea?->prioridad ?? 'media'));
    $fecha = $texto(old('fecha_limite', $tarea?->fecha_limite?->toDateString()));
@endphp

<div class="editor">
    <a href="{{ route('tareas.index') }}" class="volver">← Volver a mis tareas</a>
    <form class="panel formulario" method="POST" novalidate
          action="{{ $tarea ? route('tareas.update', $tarea->id) : route('tareas.store') }}">
        @csrf
        @if ($tarea)
            @method('PUT')
        @endif
        <h1>{{ $tarea ? 'Editar tarea' : 'Nueva tarea' }}</h1>
        <div class="campo">
            <div class="fila">
                <label for="titulo">Título</label>
                <span data-contador="titulo" class="contador" hidden></span>
            </div>
            <input id="titulo" name="titulo" value="{{ $titulo }}" type="text" required
                   placeholder="Ej. Preparar la presentación" data-limite="100"
                   @error('titulo') aria-invalid="true" aria-describedby="error-titulo" @enderror>
            @error('titulo') <p role="alert" id="error-titulo">{{ $message }}</p> @enderror
        </div>
        <div class="campo">
            <div class="fila">
                <label for="descripcion">Descripción <small>(opcional)</small></label>
                <span data-contador="descripcion" class="contador" hidden></span>
            </div>
            <textarea id="descripcion" name="descripcion" rows="4" data-limite="500"
                      placeholder="Añade detalles sobre la tarea"
                      @error('descripcion') aria-invalid="true" aria-describedby="error-descripcion" @enderror>{{ $descripcion }}</textarea>
            @error('descripcion') <p role="alert" id="error-descripcion">{{ $message }}</p> @enderror
        </div>
        <div class="opciones">
            <fieldset class="campo" @error('prioridad') aria-describedby="error-prioridad" @enderror>
                <legend>Prioridad</legend>
                <div class="niveles">
                    @foreach (['baja', 'media', 'alta'] as $nivel)
                        <label class="nivel {{ $nivel }}">
                            <input type="radio" name="prioridad" value="{{ $nivel }}" required @checked($prioridad === $nivel)>
                            <span>{{ ucfirst($nivel) }}</span>
                        </label>
                    @endforeach
                </div>
                @error('prioridad') <p role="alert" id="error-prioridad">{{ $message }}</p> @enderror
            </fieldset>
            <div class="campo">
                <label for="fecha_limite">Fecha límite <small>(opcional)</small></label>
                <input type="date" name="fecha_limite" id="fecha_limite" value="{{ $fecha }}"
                       min="{{ today()->toDateString() }}"
                       @error('fecha_limite') aria-invalid="true" aria-describedby="error-fecha" @enderror>
                @error('fecha_limite') <p role="alert" id="error-fecha">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="pie">
            <a class="cancelar" href="{{ route('tareas.index') }}">Cancelar</a>
            <button class="boton" type="submit">{{ $tarea ? 'Guardar cambios' : 'Crear tarea' }}</button>
        </div>
    </form>
</div>
