# Mis Tareas · Prueba técnica

**Nombre:** Johan Andrés Zapata Quintero

**Perfil:** Desarrollo

Aplicación de tareas personales hecha con **PHP 8.2.12**, **Laravel 11.57.2**, Blade y SQLite. No requiere registro. Permite crear y editar tareas, asignarles prioridad y fecha límite, cambiar su estado y eliminarlas con confirmación.

## Demo en Render

[Abrir Mis Tareas](https://mis-tareas-jazapata726.onrender.com/tareas)

La demo usa el plan gratuito de Render y puede tardar cerca de un minuto en abrir después de un periodo de inactividad. **Usa solo datos ficticios.** Todas las personas que visitan la aplicación pueden ver, modificar y eliminar las tareas. La base SQLite es temporal y se pierde al suspender, reiniciar o volver a desplegar el servicio.

## Ejecutar en local

Se necesita Git, Composer 2 y PHP 8.2 o superior compatible con las dependencias del proyecto. La extensión `pdo_sqlite` de PHP debe estar activa. En Windows, si no se cuenta con 7-Zip, también se recomienda habilitar `zip`. No es necesario iniciar MySQL ni instalar Node.js.

1. Clonar el repositorio y entrar al proyecto Laravel:

   ```sh
   git clone https://github.com/jazapata726-bit/PruebaTecnica.git
   cd PruebaTecnica/tareas
   ```

2. Instalar las dependencias usando las versiones de `composer.lock`:

   ```sh
   composer install
   ```

3. Copiar la configuración de ejemplo, generar la clave local y crear el archivo de base de datos. Los comandos funcionan en PowerShell y en una terminal de Linux o macOS. Si ya existen `.env` y la clave, no se deben reemplazar.

   ```sh
   php -r "copy('.env.example', '.env');"
   php artisan key:generate
   php -r "touch('database/database.sqlite');"
   ```

4. Crear las tablas e iniciar el servidor:

   ```sh
   php artisan migrate
   php artisan serve
   ```

5. Abrir [Mis Tareas](http://127.0.0.1:8000/tareas). Para detener el servidor, usar `Ctrl+C`.

## Pruebas

[Resultados de GitHub Actions para b724e8a](https://github.com/jazapata726-bit/PruebaTecnica/actions/runs/49695630183) · Pasaron las 20 pruebas de Laravel con 192 aserciones. La comprobación HTTP del contenedor también confirmó que `/tareas` respondió con código 200. El contenedor de pruebas y la demo usan PHP 8.3.

[QA.md](QA.md) contiene 21 casos de prueba y seis reportes sobre el controlador de ejemplo del enunciado.

Desde la carpeta `tareas`, ejecutar:

```sh
php artisan test
```

Las pruebas de funcionalidad usan SQLite en memoria, sin modificar la base local. Verifican las operaciones, el orden del listado, los mensajes, los datos opcionales y los límites de cada validación.

## Notas

- La fecha límite se compara con el día actual en la zona horaria de Bogotá.
- La aplicación usa CSS y JavaScript locales, sin compilación adicional. Para confirmar la eliminación se necesita JavaScript.
- Se eligió Laravel 11 por el requisito de la prueba. Composer reporta avisos de seguridad en esta versión. La demo es temporal y está destinada únicamente a la evaluación. Evita usarla en producción.
- La [teoría](RESPUESTAS.md), las [consultas en MySQL](CONSULTAS.sql) y el [registro de uso de IA](IA.md) están en la raíz. Las consultas de la Parte 2 corresponden a un ejercicio independiente: no se ejecutan en la base de tareas.
