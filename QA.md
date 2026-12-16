# Parte 4 · Calidad de Mis Tareas

## 4.1 Casos de prueba

Usar una base de pruebas y aislar cada caso. Los datos base son título «Revisar informe», prioridad media, descripción y fecha límite vacías. Cambiar solo lo indicado. Usar la fecha de Bogotá en formato AAAA-MM-DD. A × 100 significa repetir la letra A cien veces sin espacios.

Cuando el navegador limite los datos, enviar la petición desde una prueba HTTP de Laravel con `$this->from('/tareas/crear')->post('/tareas', $datos)` y revisar los errores de sesión.

**Alta válida.** Redirige a `/tareas`, muestra «Tarea creada correctamente.» y lista la nueva tarea pendiente. Abrir Editar para comprobar que los datos se guardaron completos.

**Rechazo.** Regresa al formulario con el mensaje indicado y sin crear registros.

| ID | Descripción | Pasos | Datos de entrada | Resultado esperado |
|---|---|---|---|---|
| CP-02 | Título vacío | Abrir /tareas/crear, ajustar los datos y enviar. | titulo vacío | Rechazo con «El título es obligatorio y debe tener entre 3 y 100 caracteres.». |
| CP-03 | Por debajo del mínimo | Abrir /tareas/crear, ajustar los datos y enviar. | titulo = AB | Rechazo con «El título es obligatorio y debe tener entre 3 y 100 caracteres.». |
| CP-04 | Mínimo permitido | Abrir /tareas/crear, ajustar los datos y enviar. | titulo = ABC | Alta válida. |
| CP-05 | Máximo permitido | Abrir /tareas/crear, ajustar los datos y enviar. | titulo = A × 100 | Alta válida. |
| CP-06 | Exceso de título | Abrir /tareas/crear, ajustar los datos y enviar. | titulo = A × 101 | Rechazo con «El título es obligatorio y debe tener entre 3 y 100 caracteres.». |
| CP-07 | Opcionales vacíos | Abrir /tareas/crear, ajustar los datos y enviar. | descripcion y fecha_limite vacías | Alta válida. |
| CP-08 | Descripción en el límite | Abrir /tareas/crear, ajustar los datos y enviar. | descripcion = D × 500 | Alta válida. |
| CP-09 | Exceso de descripción | Abrir /tareas/crear, ajustar los datos y enviar. | descripcion = D × 501 | Rechazo con «La descripción no puede superar los 500 caracteres.». |
| CP-10 | Prioridad ausente | Abrir /tareas/crear, ajustar los datos y enviar. | omitir prioridad | Rechazo con «La prioridad debe ser baja, media o alta.». |
| CP-11 | Prioridad fuera del catálogo | Abrir /tareas/crear, ajustar los datos y enviar. | prioridad = urgente | Rechazo con «La prioridad debe ser baja, media o alta.». |
| CP-12 | Fecha pasada | Abrir /tareas/crear, ajustar los datos y enviar. | fecha_limite = ayer | Rechazo con «La fecha límite debe ser hoy o una fecha futura.». |
| CP-13 | Límite inferior | Abrir /tareas/crear, ajustar los datos y enviar. | fecha_limite = hoy | Alta válida. |
| CP-14 | Fecha futura | Abrir /tareas/crear, ajustar los datos y enviar. | fecha_limite = mañana | Alta válida. |
| CP-15 | Fecha imposible | Abrir /tareas/crear, ajustar los datos y enviar. | fecha_limite = 2030-02-30 | Rechazo con «La fecha límite debe ser hoy o una fecha futura.». |
| CP-16 | Orden y colores | Crear las tres tareas en el orden indicado con un segundo de separación. Abrir /tareas. | Llamar (baja), Revisar (media), Enviar (alta). | Bajo «Mis Tareas» aparecen Enviar, Revisar y Llamar con insignias roja, amarilla y verde respectivamente. |
| CP-17 | Editar | Pulsar Editar, revisar los datos precargados, cambiar la prioridad y guardar. Volver a abrir. | Tarea base, cambiar de media a alta. | Redirige a /tareas con «Tarea actualizada correctamente.». El mismo registro conserva el título y muestra prioridad alta. |
| CP-18 | Edición inválida | Editar, guardar y consultar de nuevo el registro original. | Tarea base, titulo = AB. | Muestra «El título es obligatorio y debe tener entre 3 y 100 caracteres.». Conserva «Revisar informe». |
| CP-19 | Completar | Pulsar Marcar como completada y recargar el listado. | Tarea pendiente. | Redirige al listado sin mensaje. Persisten la marca ✓ y el título tachado. |
| CP-20 | Reabrir | Pulsar Desmarcar y recargar. | Tarea completada. | Redirige al listado sin mensaje. Desaparecen la marca y el tachado. Sigue pendiente tras recargar. |
| CP-21 | Cancelar eliminación | Pulsar Eliminar, cancelar y recargar. | Tarea «Archivar», JavaScript activo. | Pide confirmación antes del envío. No se envía DELETE y «Archivar» permanece. |
| CP-22 | Confirmar eliminación | Pulsar Eliminar en «Archivar», aceptar y recargar tras leer el aviso. | Tareas «Archivar» y «Enviar». | Redirige a /tareas con «Tarea eliminada.». Solo queda «Enviar». |

## 4.2 Revisión del controlador del enunciado

Los resultados obtenidos se deducen por inspección del fragmento de la página 6. No se ejecutó el ejemplo. Para aislar las reglas de `store`, se presupone que `mensajes()` está disponible y devuelve los textos de la Parte 3.

### BUG-01 · El cambio de estado se pierde al recargar

- **Severidad** Alta
- **Método** `TareaController::toggle()`
- **Pasos para reproducir** Crear una tarea pendiente. Marcarla como completada y volver a consultar su fila.
- **Resultado esperado** El campo completada queda en verdadero y la marca se conserva.
- **Resultado obtenido por inspección** La asignación solo cambia la instancia en memoria. La consulta posterior recupera el estado anterior.
- **Corrección propuesta** Llamar a `$tarea->save()` antes de redirigir.

### BUG-02 · Se admite un título de 101 caracteres

- **Severidad** Media
- **Método** `TareaController::store()`
- **Pasos para reproducir** Enviar POST a `/tareas` con título A × 101 y prioridad media. Revisar la sesión.
- **Resultado esperado** El título es obligatorio y debe tener entre 3 y 100 caracteres. No se crea la tarea.
- **Resultado obtenido por inspección** La regla `max:150` acepta el título y se intenta insertarlo. El resultado de la inserción depende del motor.
- **Corrección propuesta** Cambiar `max:150` por `max:100`.

### BUG-03 · Se rechaza una tarea que vence hoy

- **Severidad** Alta
- **Método** `TareaController::store()`
- **Pasos para reproducir** Enviar POST a `/tareas` con los datos base y la fecha de hoy.
- **Resultado esperado** Se crea la tarea y aparece «Tarea creada correctamente.».
- **Resultado obtenido por inspección** `after:today` excluye hoy. La validación devuelve un error de fecha.
- **Corrección propuesta** Usar `after_or_equal:today`.

### BUG-04 · Se admite una prioridad inexistente

- **Severidad** Media
- **Método** `TareaController::store()`
- **Pasos para reproducir** Enviar POST a `/tareas` con los datos base y prioridad `urgente`.
- **Resultado esperado** Se rechaza antes de guardar con «La prioridad debe ser baja, media o alta.».
- **Resultado obtenido por inspección** La lista admite `urgente`. Se intenta guardar un valor incompatible con el enum.
- **Corrección propuesta** Limitar la regla a `in:baja,media,alta`.

### BUG-05 · El listado empieza por la tarea más antigua

- **Severidad** Media
- **Método** `TareaController::index()`
- **Pasos para reproducir** Crear «Primera», esperar un segundo, crear «Segunda» y abrir `/tareas`.
- **Resultado esperado** Se muestra «Segunda» antes de «Primera».
- **Resultado obtenido por inspección** La consulta ascendente devuelve «Primera» antes de «Segunda».
- **Corrección propuesta** Ordenar con `orderByDesc('created_at')`.

### BUG-06 · El aviso de eliminación no coincide con el requerido

- **Severidad** Baja
- **Método** `TareaController::destroy()`
- **Pasos para reproducir** Eliminar una tarea existente, confirmar y leer el aviso del listado.
- **Resultado esperado** «Tarea eliminada.»
- **Resultado obtenido por inspección** «Tarea eliminada correctamente.»
- **Corrección propuesta** Cambiar el mensaje flash de `success` a «Tarea eliminada.».

**Alcance del fragmento.** Si representa la clase completa y no hay métodos heredados, faltan `create`, `edit` y `update`. También falta definir `mensajes()`. En ese escenario la llamada fallaría antes de validar. Se deben implementar las acciones y proporcionar los mensajes, por ejemplo mediante un Form Request.
