# Uso de IA

## Herramienta y alcance

Se utilizó ChatGPT con acceso al proyecto para orientar el uso de Git en IntelliJ, preparar las consultas de la Parte 2, ajustar los mensajes de los commits e implementar y probar la aplicación Laravel de la Parte 3.

## Solicitudes principales

- «explicame paso a paso como hacer un commit en inteli»
- «en este mismo proyecto que subimos a git, necesito que le agregues ahora en un CONSULTAS.sql la respuesta de la parte 2 con la misma sintaxis que yo hice la parte 1»
- «cambia los nombres de el primer commit y el segundo commit a uno correspondiente según lo que me piden en la pentultima página que me dice como deberian de ir los nombres de git - commit.»
- «has toda la parte 3 de lo que te piden en el documento y de la forma en la que te lo piden»

## Ajustes y motivos

El solicitante pidió conservar su estilo al resolver SQL y corregir los mensajes iniciales de Git para cumplir el formato del enunciado. La IA aplicó los cambios y realizó las siguientes comprobaciones:

- Cambió los mensajes de los dos primeros commits sin modificar el contenido de `RESPUESTAS.md` ni `CONSULTAS.sql`.
- Usó las mismas validaciones al crear y editar, para que ambos formularios devuelvan los mensajes exigidos. Verificó que hoy sea una fecha válida y que ayer no lo sea.
- Al volver al formulario después de un error, solo muestra texto en los campos. Esto evita un error al recibir un arreglo en lugar de una cadena.
- Reunió el layout y las vistas en `resources/views/tareas/` al contrastar las rutas con las del enunciado.
- Probó el guardado y la eliminación, el cambio de estado en ambos sentidos y los límites de 3, 100 y 500 caracteres. Las pruebas se ejecutan en una base en memoria para mantener separados los datos de prueba y los personales.

En la Parte 3 la implementación y las pruebas fueron asistidas por IA. No se atribuyen al candidato correcciones manuales del código que no se hayan confirmado.

## Parte 4 · Casos de prueba y revisión de código

Se utilizó ChatGPT (Codex) para comparar el enunciado con el repositorio y preparar QA.md.

Solicitud principal (extracto)

> revisa este github el cual está la parte 1, 2 y 3 del documento que dice que es la prueba tecnica pasantia desarrollo y QA. Ahora, despues de leer lo que llevo, necesito que hagas la parte numero 4 que seria la ultima que me falta

La IA separó los defectos del controlador de ejemplo de los hallazgos del proyecto. Por ejemplo, el fragmento del enunciado cambia el estado en memoria, mientras que el controlador del repositorio sí llama a save(). También distinguió entre pasar la validación y conseguir que la base de datos acepte el registro, porque una prioridad fuera del catálogo puede fallar al insertar.

La revisión de esta parte fue estática. Los casos de QA.md describen comprobaciones propuestas. No se ejecutó la aplicación en esta revisión ni se atribuyen al candidato ajustes manuales sin confirmar.

## Revisión de la entrega

ChatGPT (Codex) también preparó una versión breve de las 14 respuestas a partir del texto original para ajustarlas a la extensión solicitada. Completó la pregunta 6 sobre Composer y enlazó los casos de prueba desde el README. Las cuatro consultas se comprobaron con datos ficticios en SQLite en memoria. Esta comprobación cubrió la lógica de las consultas y queda pendiente su ejecución en MySQL.


## Pruebas automatizadas y despliegue

Solicitud resumida en español: completar los dos puntos opcionales de la prueba técnica.

Después de la revisión estática, ChatGPT (Codex) ayudó a configurar Docker y GitHub Actions para ejecutar las pruebas existentes. En el primer intento pasaron las pruebas de Laravel, pero la petición HTTP se interrumpió mientras Apache iniciaba. Se añadieron reintentos con un límite de tiempo para comprobar la página cuando el servidor estuviera listo. En la ejecución de b724e8a pasaron 20 pruebas con 192 aserciones y la ruta /tareas respondió con HTTP 200.

Con ayuda de un tercero se publicó la demo en el plan gratuito de Render. Se añadió un aviso de datos ficticios porque las tareas son públicas y temporales. Se creó una tarea de prueba, se marcó como completada, se cambió su prioridad y se eliminó al terminar.
