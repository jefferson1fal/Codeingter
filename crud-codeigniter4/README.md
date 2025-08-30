# CodeIgniter 4 Framework

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.
More information can be found at the [official site](https://codeigniter.com).

This repository holds the distributable version of the framework.
It has been built from the
[development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/)
corresponding to the latest version of the framework.

## Important Change with index.php

`index.php` is no longer in the root of the project! It has been moved inside the *public* folder,
for better security and separation of components.

This means that you should configure your web server to "point" to your project's *public* folder, and
not to the project root. A better practice would be to configure a virtual host to point there. A poor practice would be to point your web server to the project root and expect to enter *public/...*, as the rest of your logic and the
framework are exposed.

**Please** read the user guide for a better explanation of how CI4 works!

## Repository Management

We use GitHub issues, in our main repository, to track **BUGS** and to track approved **DEVELOPMENT** work packages.
We use our [forum](http://forum.codeigniter.com) to provide SUPPORT and to discuss
FEATURE REQUESTS.

This repository is a "distribution" one, built by our release preparation script.
Problems with it can be raised on our forum, or as issues in the main repository.

## Contributing

We welcome contributions from the community.

Please read the [*Contributing to CodeIgniter*](https://github.com/codeigniter4/CodeIgniter4/blob/develop/CONTRIBUTING.md) section in the development repository.

## Server Requirements

PHP version 8.1 or higher is required, with the following extensions installed:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)

> [!WARNING]
> - The end of life date for PHP 7.4 was November 28, 2022.
> - The end of life date for PHP 8.0 was November 26, 2023.
> - If you are still using PHP 7.4 or 8.0, you should upgrade immediately.
> - The end of life date for PHP 8.1 will be December 31, 2025.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library

# Proyecto CodeIgniter 4 - Instrucciones para ejecutar

Este proyecto es una base en CodeIgniter 4 con Materialize y conexión a MariaDB. A continuación están las instrucciones necesarias para dejarlo corriendo en Windows (PowerShell) y resolver errores comunes.

Requisitos
- PHP 7.3 o superior (la versión de CodeIgniter 4 usada requiere >=7.3). Verifica con: php -v
- Extensiones de PHP: mysqli, mbstring, intl, openssl (según configuración de tu PHP)
- Composer (para dependencias, si aplica)
- MariaDB / MySQL (puedes usar XAMPP)
- Acceso a PowerShell o terminal

Pasos para preparar el proyecto
1) Descomprime o clona el proyecto en una carpeta, por ejemplo:
   C:\Users\jeffa\Downloads\crud-codeigniter4

2) Instalar dependencias (si el proyecto las usa):
   composer install

3) Configurar variables y base de datos
   - Puedes copiar el archivo de ejemplo de entorno si existe: copia el archivo `env` a `.env` y edítalo.
   - Abrir el archivo de conexión: app/Config/Database.php y colocar tu usuario y password de MariaDB en la configuración $default. Ejemplo:
     public $default = [
         'DSN'      => '',
         'hostname' => '127.0.0.1',
         'username' => 'tu_usuario',
         'password' => 'tu_contraseña',
         'database' => 'umg',
         ...
     ];
   - Crear la base de datos (ejemplo nombre: umg) y cargar el script SQL provisto `script.sql` usando phpMyAdmin o desde línea de comandos:
     mysql -u tu_usuario -p umg < script.sql

4) Crear tabla intermedia alumno_curso (relación N:N)
   Si al intentar crear la tabla recibes el error: "Can't create table ... (errno: 150 Foreign key constraint is incorrectly formed)", normalmente es porque las columnas referenciadas no coinciden en tipo o el motor no es InnoDB.

   - Asegúrate que las tablas `alumno` y `curso` utilicen ENGINE=InnoDB y que las columnas id sean del mismo tipo (por ejemplo INT NOT NULL AUTO_INCREMENT). Si las ids son UNSIGNED, la FK debe ser UNSIGNED también.

   - Ejemplo de sentencia correcta (ajusta UNSIGNED según tus tablas):
     CREATE TABLE alumno_curso (
       id INT AUTO_INCREMENT PRIMARY KEY,
       alumno_id INT NOT NULL,
       curso_id INT NOT NULL,
       fecha_asignacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       FOREIGN KEY (alumno_id) REFERENCES alumno(id) ON DELETE CASCADE ON UPDATE CASCADE,
       FOREIGN KEY (curso_id) REFERENCES curso(id) ON DELETE CASCADE ON UPDATE CASCADE
     ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

   - Si tus tablas usan `INT UNSIGNED`, usa `alumno_id INT UNSIGNED NOT NULL`, `curso_id INT UNSIGNED NOT NULL`.

5) Permisos de carpetas
   - Asegúrate de que la carpeta writable/ tenga permisos de escritura para el usuario que ejecuta PHP (en Windows normalmente no es problema).

Ejecutar el servidor de desarrollo (PowerShell en Windows)
1) Abrir PowerShell y moverse a la carpeta que contiene el archivo `spark`. Muchas veces está en la raíz del proyecto. Ejemplo:
   cd "C:\Users\jeffa\Downloads\crud-codeigniter4"

2) Verificar que `spark` existe:
   dir .\spark

3) Ejecutar el servidor usando tu PHP de XAMPP o el PHP en PATH.
   - Si usas PHP de XAMPP (ejemplo):
     C:\xampp\php\php.exe .\spark serve
   - Si php está en el PATH:
     php .\spark serve

Notas para PowerShell:
- Usa .\spark (prefijo .\) para ejecutar el archivo y no uses operadores como && entre comandos en la misma línea.
- Si obtienes "Could not open input file: spark" significa que no estás en la carpeta que contiene `spark`.
- Si no puedes usar spark por alguna razón, alternativa rápida:
  C:\xampp\php\php.exe -S localhost:8080 -t public
  Luego abrir en el navegador: http://localhost:8080

Rutas y configuración extra
- El proyecto puede requerir registrar nuevas rutas en: app/Config/Routes.php
- Configura app/Config/Database.php con tus credenciales.

Errores comunes y soluciones rápidas
- "Could not open input file: spark" -> estás en otra carpeta; busca el archivo con:
  Get-ChildItem -Path "C:\Users\jeffa\Downloads\crud-codeigniter4" -Recurse -Filter spark -File
  Luego cd a la carpeta que contenga spark y ejecuta php .\spark serve

- Error 150 al crear FK -> revisa engine y tipos (InnoDB y tipos coincidentes, unsigned vs signed).
  Verifica con:
  SHOW CREATE TABLE alumno;
  SHOW CREATE TABLE curso;

- Si la aplicación no carga o falla, revisa los logs en writable/logs/ y activa el entorno de desarrollo en el archivo .env (CI_ENVIRONMENT = development).

Resumen rápido de comandos útiles (PowerShell, ejecuta una línea a la vez):
- php -v
- cd "C:\Users\jeffa\Downloads\crud-codeigniter4"
- dir .\spark
- C:\xampp\php\php.exe .\spark serve
- (alternativa) C:\xampp\php\php.exe -S localhost:8080 -t public

Si necesitas, puedo actualizar este README con comandos exactos según la estructura de tu proyecto (pega la salida de Get-ChildItem -Recurse -Filter spark -File y el contenido de app/Config/Database.php si quieres ayuda para configurarlo).
