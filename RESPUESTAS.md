# PruebaTecnica

Parte 1 - Teoría

A. CONCEPTOS - PREGUNTAS

1. ¿Qué es el patrón MVC y qué responsabilidad tiene cada parte?
2. Diferencia entre los métodos HTTP GET y POST. ¿Cuándo usarías cada uno? 
3. ¿Qué es Eloquent en Laravel y qué problema resuelve? 
4. ¿Qué hace el comando php artisan migrate y para qué sirven las migraciones?
5. Diferencia entre == y === en PHP. Da un ejemplo donde el resultado cambie. 
6. ¿Qué es Composer y cuál es la diferencia entre composer install y 
7. En Git, ¿cuál es la diferencia entre git pull y git fetch ?

A. CONCEPTOS - RESPUESTAS

1. Patrón MVC.

Es un patrón de arquitectura que separa la aplicación en tres capas para que cada una tenga una única responsabilidad:

 -Modelo (Model): representa los datos y la lógica de negocio. Se comunica con la base de datos, valida y aplica las reglas del dominio.
 -Vista (View): es la capa de presentación. Muestra la información al usuario (HTML, plantillas Blade, etc.) sin contener lógica de negocio.
 -Controlador (Controller): recibe la petición del usuario, coordina al modelo para obtener o modificar datos y decide qué vista devolver.

Beneficio: código más ordenado, mantenible y testeable, y permite que varias personas trabajen en capas distintas sin pisarse.

---

2. 	GET vs POST en HTTP

|   | Get  | Post   |
|---|---|---|
|Propósito    |Obtener/leer un recurso    |Enviar datos para crear o procesar algo
|  Datos |  En la URL (query string) |  En el cuerpo (body) de la petición |
| Seguridad  | Los datos quedan visibles en URL, historial y logs  |Más adecuado para datos sensibles (siempre con HTTPS)   |
| Idempotente  |Sí, no debe modificar estado   |No, puede crear un recurso nuevo en cada llamada   |
|Caché   |Se puede cachear y guardar en favoritos   |Normalmente no se cachea   |
|   Límite de tamaño| Limitado por la longitud de la URL  |Prácticamente sin límite   |

Cuándo usar cada uno:

GET: listar productos, buscar, filtrar, paginar, ver el detalle de un registro.
POST: login, registro de usuarios, enviar formularios, crear un pedido, subir archivos.

---

3. Eloquent en Laravel

Es el ORM (Object-Relational Mapper) de Laravel. Cada tabla de la base de datos se asocia a un modelo (una clase PHP) y cada fila es una instancia de ese modelo.

Problema que resuelve: evita escribir SQL manual y repetitivo, y reduce el desfase entre el mundo orientado a objetos y el relacional. Además ofrece:

 *Consultas expresivas: User::where('active', true)->get();

 *Relaciones (hasMany, belongsTo, belongsToMany, etc.).

 *Protección contra inyección SQL mediante consultas preparadas.
 
 *Funciones útiles como:
 
    -> Mass assignment: guardar varios campos de una vez (User::create($datos)). Se protege indicando en el modelo qué campos se permiten ($fillable).
    -> Scopes: consultas reutilizables con nombre. Ejemplo: User::active()->get().
    -> Accessors/Mutators: transforman un dato al leerlo o guardarlo (por ejemplo, guardar siempre el email en minúsculas).
    -> Soft deletes: en vez de borrar la fila de verdad, se marca como eliminada (deleted_at), por si necesitas recuperarla.

---

4. php artisan migrate y las migraciones

Las migraciones son archivos PHP que describen la estructura de la base de datos (crear tablas, columnas, índices, llaves foráneas), funcionando como control de versiones del esquema.

php artisan migrate ejecuta todas las migraciones pendientes, es decir, las que aún no se han aplicado, y registra cuáles se ejecutaron en la tabla migrations.

Para qué sirven:

Todo el equipo tiene el mismo esquema de base de datos en todos los entornos.
Los cambios quedan versionados en Git.
Se pueden revertir con php artisan migrate:rollback.
Se evita modificar la base de datos a mano.

5. == vs === en PHP
  - == (igualdad débil): compara solo el valor, haciendo conversión de tipos.
  - === (igualdad estricta): compara valor y tipo.

En php: 
 - var_dump("1" == "01");     // true  (ambos se convierten a número)
  -  var_dump(100 == "1e2");    // true  (notación científica)
   - var_dump(5 == "5");        // true
 - var_dump(5 === "5");       // false (int vs string)
 - var_dump(null == false);   // true
 - var_dump(null === false);  // false

El resultado cambia en 5 == "5" (true) frente a 5 === "5" (false). Buena práctica: usar === por defecto para evitar errores sutiles.

---

6. Composer: composer install vs composer update

Composer es el gestor de dependencias de PHP: descarga y administra las librerías que usa el proyecto, definidas en composer.json, y genera el autoloader.

composer install: instala las dependencias exactamente en las versiones registradas en composer.lock. Si no existe el lock, lo genera. Garantiza que todos usen las mismas versiones; es lo que se usa al clonar un proyecto y en producción/CI.
composer update: ignora el lock, busca las versiones más recientes permitidas por las restricciones de composer.json y actualiza el composer.lock. Se usa cuando se quiere actualizar paquetes de forma consciente.

---

7. git pull vs git fetch

 - git fetch: descarga los cambios del repositorio remoto (commits, ramas, tags) sin modificar tu rama ni tu directorio de trabajo. Te permite revisar qué hay de nuevo antes de integrarlo (por ejemplo, con git diff origin/main).
  - git pull: es equivalente a git fetch + git merge (o git rebase si se configura). Descarga y además integra los cambios en tu rama actual.

Resumen: fetch es seguro y solo informa; pull actualiza tu código local. Muchos desarrolladores prefieren fetch y luego integrar manualmente para tener más control.

B. SITUACIONES - PREGUNTAS
 8. Un usuario reporta: “Creo una tarea, le doy guardar y no pasa nada”. ¿Qué pasos sigues para encontrar la causa? 
9. Tu código funciona en tu computador, pero en el servidor muestra “Error 500”. ¿Qué revisas primero y por qué?
10. Revisando el código de un compañero ves la contraseña de la base de datos escrita directamente en un archivo que va al repositorio. ¿Qué haces y cómo debería manejarse?
11. Una consulta que antes respondía rápido ahora tarda varios segundos porque la tabla creció a cientos de miles de registros. ¿Qué revisarías? 
12. Te asignan una tarea cuyo requisito es ambiguo, tu líder no responde hasta mañana y la entrega es hoy. ¿Qué haces? 
13. Explica la diferencia entre una prueba unitaria, una de integración y una end-to-end. Da un ejemplo de cada una usando la app de tareas de la
14. Encontraste un bug. ¿Qué información debe tener un buen reporte para que un desarrollador lo pueda corregir sin preguntarte nada?

B. SITUACIONES - RESPUESTAS

8. 
   Comenzaría realizando el mismo proceso que hizo el usuario para comprobar si el problema también me ocurre. Después, utilizaría las herramientas de desarrollo del navegador para identificar posibles errores de JavaScript en la consola y verificar en la pestaña Red si la solicitud se está enviando correctamente y qué respuesta devuelve el servidor.

También consultaría el archivo storage/logs/laravel.log para identificar posibles errores internos. Finalmente, comprobaría que la ruta, el método POST, el token @csrf y las validaciones del formulario estén configurados correctamente, ya que podría existir un error que no se esté mostrando al usuario.

--- 

9. 
   Lo primero que haría sería consultar los registros de errores de Laravel o del servidor web, porque estos permiten conocer la causa del problema sin tener que hacer suposiciones.

Luego, revisaría las diferencias entre el entorno local y el servidor, verificando la configuración del archivo .env, la versión de PHP, las extensiones instaladas, la instalación de las dependencias mediante Composer, el estado de las migraciones y los permisos de escritura de las carpetas storage y bootstrap/cache.

--- 

10. Archivo que va al repositorio. ¿Qué haces y cómo debería manejarse?
    Informaría inmediatamente a mi compañero y al líder del equipo sobre el riesgo de seguridad. Lo primero sería cambiar la contraseña de la base de datos, debido a que eliminarla del archivo no garantiza su seguridad, pues puede permanecer en el historial de Git.

La manera correcta de manejar esta información es mediante variables de entorno en el archivo .env, utilizando env() desde los archivos de configuración de Laravel. Además, este archivo debe estar incluido en .gitignore y se debe compartir un .env.example que sirva como referencia, pero que no contenga información confidencial.

--- 

11.
    Utilizaría EXPLAIN para entender cómo se está ejecutando la consulta y determinar si está recorriendo una cantidad innecesaria de registros. Después, comprobaría si las columnas utilizadas en WHERE, JOIN y ORDER BY cuentan con los índices adecuados.

También revisaría si es necesario recuperar toda la información solicitada o si se puede optimizar seleccionando únicamente los datos necesarios y utilizando paginación. En Laravel, verificaría que no exista un problema de consultas N+1, el cual se puede solucionar mediante with().

Si después de estos ajustes el rendimiento continúa siendo bajo, evaluaría la posibilidad de utilizar la memoria caché para evitar ejecutar repetidamente la misma consulta.

--- 

12. 
    Primero, dejaría registradas las dudas que tengo sobre el requisito y se las comunicaría a mi líder. Como no puedo esperar hasta el día siguiente, continuaría trabajando con la interpretación que considere más razonable, dejando constancia de las decisiones que tomé.

Daría prioridad a las partes del requisito que están claras y procuraría desarrollar una solución que pueda modificarse fácilmente. Al momento de realizar la entrega, explicaría las decisiones tomadas y los puntos pendientes de confirmar, para evitar confusiones y reducir posibles correcciones.

---

13.
    Prueba unitaria: se encarga de comprobar el funcionamiento de una parte específica del código de manera independiente, sin necesidad de utilizar la base de datos o el navegador.

Ejemplo: crear una instancia del modelo Tarea asignando el valor 1 al atributo completada y una fecha al atributo fecha_limite. Después, verificar que el primero se convierta en un valor booleano true y que el segundo sea reconocido como un objeto de fecha. De esta manera se comprueba que las conversiones de datos del modelo funcionen correctamente.

Prueba de integración: permite verificar que diferentes componentes de la aplicación trabajen correctamente entre sí, como las rutas, los controladores, las validaciones y la base de datos.

Ejemplo: enviar una solicitud POST a /tareas con información válida y comprobar que la aplicación redirija al listado de tareas, muestre el mensaje «Tarea creada correctamente.» y almacene el registro en la base de datos.

También se podría enviar un título de solamente dos caracteres para comprobar que el sistema muestre el mensaje de validación correspondiente e impida guardar la tarea.

Prueba end-to-end (E2E): consiste en evaluar un proceso completo de la aplicación, simulando las acciones que realizaría un usuario real mediante herramientas como Laravel Dusk, Playwright o Cypress.

Ejemplo: ingresar al formulario de creación de tareas, completar los campos de título y prioridad, guardar la información y verificar que aparezca correctamente en el listado. Luego, marcar la tarea como completada y comprobar que se muestre tachada. Finalmente, eliminarla, aceptar la confirmación y verificar que ya no aparezca en la lista.

--- 

14. 
    Un buen reporte de errores debe contener la información suficiente para que el desarrollador pueda identificar, reproducir y solucionar el problema.

Debe incluir:
- Título: una descripción breve y precisa del error.
- Pasos de reproducción: instrucciones ordenadas que permitan recrear el problema.
- Resultado esperado: lo que debería suceder si la aplicación funcionara correctamente.
- Resultado obtenido: lo que realmente sucede al realizar el proceso.
- Entorno: sistema operativo, navegador, versión y entorno donde se presenta el error.
- Evidencias: imágenes, grabaciones o mensajes de error obtenidos desde la consola o los registros del sistema.
- Frecuencia: indicar si el problema ocurre constantemente o en determinadas ocasiones.
- Gravedad: explicar cuánto afecta el error al funcionamiento de la aplicación y a la experiencia del usuario.