# Parte 1 · Teoría

## A. Conceptos

### 1. ¿Qué responsabilidad tiene cada parte de MVC?

El modelo representa los datos y las reglas del negocio. La vista presenta la información al usuario.  
El controlador recibe la petición, coordina las operaciones con el modelo y devuelve una respuesta.

### 2. ¿Cuándo usaría GET y POST?

Usaría GET para consultar información, por ejemplo, al abrir el listado de tareas.  
Usaría POST para enviar datos que el servidor debe procesar, como al crear una tarea.

### 3. ¿Qué es Eloquent y qué problema resuelve?

Es el ORM de Laravel. Permite trabajar con las tablas y sus relaciones mediante modelos de PHP.  
Por ejemplo, con `Tarea::findOrFail($id)` puedo buscar una tarea por su clave sin escribir la consulta SQL.

### 4. ¿Para qué sirven las migraciones y qué hace `php artisan migrate`?

Las migraciones permiten llevar un control de los cambios en la estructura de la base de datos.  
El comando ejecuta las migraciones pendientes y registra cuáles se aplicaron en ese entorno.

### 5. ¿En qué se diferencian `==` y `===` en PHP?

`==` compara los valores y puede convertir los tipos de datos. `===` exige que también coincidan los tipos.  
Por ejemplo, `5 == "5"` devuelve `true`, mientras que `5 === "5"` devuelve `false`.

### 6. ¿Qué es Composer y cuál es la diferencia entre `composer install` y `composer update`?

Composer administra las dependencias de PHP. Al clonar el proyecto usaría `install` para instalar las versiones de `composer.lock`.  
Si quiero actualizar las dependencias, `update` resuelve las versiones permitidas por `composer.json` y actualiza el archivo de bloqueo.

### 7. ¿En qué se diferencian `git fetch` y `git pull`?

Con `git fetch` descargo los cambios del repositorio remoto y puedo revisarlos antes de integrarlos.  
`git pull` también intenta integrarlos en la rama actual mediante una fusión o un rebase, según la configuración.

## B. Situaciones

### 8. El usuario guarda una tarea y parece que no pasa nada. ¿Qué revisaría?

Repetiría el proceso con los mismos datos y revisaría la consola y la pestaña Red para ver si salió el POST.  
Si llegó al servidor, comprobaría la respuesta, el token CSRF, los errores de validación y el registro de Laravel.

### 9. La aplicación funciona en local y devuelve un error 500 en el servidor. ¿Por dónde empezaría?

Consultaría los registros de Laravel y del servidor a la hora del fallo para identificar la excepción.  
Según el error, compararía las versiones de PHP, las dependencias, la configuración, las migraciones y los permisos de escritura.

### 10. ¿Qué haría si encuentro una contraseña de la base de datos en el código?

Avisaría al equipo y retiraría la contraseña del código. Si ya se compartió, pediría rotarla de inmediato porque puede quedar en el historial.  
La cargaría desde la configuración mediante variables de entorno, excluiría `.env` de Git y dejaría un `.env.example` sin secretos.

### 11. ¿Qué revisaría si una consulta se vuelve lenta al crecer la tabla?

Usaría `EXPLAIN` para revisar cuántas filas examina la consulta y qué índices utiliza al filtrar, unir y ordenar.  
Según el resultado, ajustaría índices, reduciría las columnas o paginaría. Compararía los tiempos antes y después con los mismos datos.

### 12. El requisito es ambiguo, la entrega es hoy y el líder responde mañana. ¿Qué haría?

Dejaría la duda por escrito y avanzaría con lo que está claro. Si debo decidir algo hoy, elegiría una opción fácil de modificar.  
Al entregar explicaría qué asumí, qué impacto tiene esa decisión y qué falta confirmar con el líder.

### 13. ¿Cómo distinguiría las pruebas unitarias, de integración y de extremo a extremo?

**Unitaria.** Comprobaría en una instancia de `Tarea` que el valor 1 de `completada` se convierte en `true`, sin guardar nada.  
**Integración.** Enviaría un POST a `/tareas` y verificaría la redirección, el mensaje y el registro en la base de pruebas.  
**De extremo a extremo.** Desde el navegador crearía una tarea, la marcaría, recargaría el listado y confirmaría su eliminación.

### 14. ¿Qué debe contener un reporte de error?

Incluiría un título, la versión y el entorno, las condiciones iniciales, los datos y los pasos para reproducirlo.  
Compararía el resultado esperado con el obtenido e indicaría la frecuencia, la gravedad y las evidencias disponibles.
