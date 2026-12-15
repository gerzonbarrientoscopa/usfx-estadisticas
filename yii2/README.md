# Portal de Estadísticas Universitarias

La nueva aplicación usa Yii2 y PHP 8.4. El directorio `web/` es el único
document root de la aplicación; el PHP legado permanece fuera de ese directorio
y no se ejecuta desde Apache.

## Ejecución en Replit

Configura `SESSION_SECRET` en Secrets. Para iniciar el servidor de desarrollo:

```sh
APP_ENV=dev php -S 0.0.0.0:5000 -t yii2/web yii2/router.php
```

Para autenticar y consultar informes, configura también las variables
`SQLSERVER_ACADEMICA_HOST`, `SQLSERVER_ACADEMICA_USER`,
`SQLSERVER_ACADEMICA_PASSWORD`, `SQLSERVER_ESTADISTICAS_HOST`,
`SQLSERVER_ESTADISTICAS_USER` y `SQLSERVER_ESTADISTICAS_PASSWORD`.
Puedes incluir el puerto en el host con el formato `servidor,1433`.

## Ejecución en servidor propio (bare metal)

La aplicación carga `.env` desde la raíz del repositorio antes de iniciar Yii2.
No hace falta registrar estos valores en las variables del sistema operativo:

1. Copia `.env.example` a `.env` desde la raíz del repositorio.
2. Configura `SESSION_SECRET` y los parámetros de ambas bases de datos en `.env`.
   Para producción, usa `APP_ENV=prod`, `COOKIE_SECURE=true` y `FORCE_HTTPS=true`;
   completa `CANONICAL_HOST` con el dominio público.
3. Restringe el archivo al usuario de PHP. En Debian con Apache, por ejemplo:

   ```sh
   sudo chown root:www-data .env
   sudo chmod 640 .env
   ```

   Si PHP-FPM o Apache usa otro usuario/grupo, adapta la propiedad y los permisos.
4. Instala las dependencias con `composer install --working-dir=yii2 --no-dev --optimize-autoloader`.
5. Configura el `DocumentRoot` del servidor web como `yii2/web`.

El archivo `.env` permanece fuera del directorio público y está excluido de Git.
El cargador de PHP lee sus valores antes de iniciar Yii2, sin ejecutar
`putenv()`.

## Permisos de SQL Server

El script `../sql/permisos.sql` permite configurar cualquier login existente o
crear un login SQL Server nuevo para `Academica` y `Estadisticas`, que deben
estar en la misma instancia. Al inicio del archivo, cambia `@LoginName` por el
login deseado y establece `@CrearLogin = 0` para usar uno existente o `1` para
crear uno si no existe. Los logins Windows/AD deben existir y usar
`@CrearLogin = 0`. Ejecútalo completo con una cuenta DBA.

El script crea el usuario correspondiente en ambas bases y le asigna un rol con
`SELECT` y `EXECUTE` únicamente sobre objetos usados por la aplicación; no
asigna `db_owner` ni permisos de escritura. Si crea un login, muestra su
contraseña una vez para guardarla en `.env`; si ya existe, no la cambia ni
revela. Configura en `.env` el login y la contraseña vigente para las dos
conexiones Yii2. El script no quita roles ni permisos preexistentes.

El informe de aprobados/reprobados también consulta el servidor vinculado
`172.17.1.30`, base `rrhh`. El DBA debe autorizar esa conexión por separado.
El script valida los objetos conocidos en `Academica` y `Estadisticas`, pero no
puede revisar dependencias internas o SQL dinámico de los procedimientos ni
los permisos del servidor vinculado. Si aparece otro error, revisa el objeto y
concede solo el permiso puntual que falte. El script no quita permisos previos.

## Ejecución con Docker Compose

1. Copia `.env.example` a `.env`.
2. Genera un valor privado para `SESSION_SECRET` con
   `openssl rand -hex 32` y configura las variables de ambas bases.
3. Lee y acepta la licencia de Microsoft ODBC Driver 18. Solo entonces cambia
   `ACCEPT_ODBC_EULA=Y` en `.env`.
4. Ejecuta `docker compose up --build`.
5. Abre `http://localhost:8080` (el `.env.example` desactiva la redirección
   HTTPS para este uso local).

Compose usa PHP 8.4, Apache, el controlador oficial PDO_SQLSRV y ODBC Driver 18.
Compose lee `.env` en el host e inyecta los valores al contenedor.
En HTTP local, establece `COOKIE_SECURE=false` y `FORCE_HTTPS=false` en `.env`.
En producción, establece `FORCE_HTTPS=true` y `COOKIE_SECURE=true`; configura
`CANONICAL_HOST` con el dominio público y `TRUST_PROXY=1` solo si el proxy
elimina y establece correctamente `X-Forwarded-Proto`.

## Compatibilidad temporal con SQL Server 2012

`compose.yaml` carga `openssl.cnf` mediante `OPENSSL_CONF` para permitir el uso
de protocolos y cifrados TLS antiguos. Esto reduce la seguridad de todas las
conexiones OpenSSL del contenedor, no solo de SQL Server. Úsalo únicamente
mientras sea necesario y retíralo después de actualizar SQL Server y confiar en
su certificado TLS. La conexión PDO valida el certificado del servidor por
defecto (`SQLSERVER_TRUST_SERVER_CERTIFICATE=no`); solo si SQL Server 2012 usa
un certificado autofirmado temporalmente, establece
`SQLSERVER_TRUST_SERVER_CERTIFICATE=yes` en `.env`.

El inicio institucional conserva el callback `/validar.php?cu=...&nu=...&hu=...`.
El parámetro `hu` mantiene el formato heredado de segundos desde medianoche y
vence en 60 segundos. `cu` se consulta con parámetros enlazados. El nivel `nu`
se valida, pero no concede permisos; la aplicación no usa datos de autorización
controlados por el navegador.

## Comprobaciones

```sh
composer --working-dir=yii2 install
composer --working-dir=yii2 tests
composer --working-dir=yii2 audit
```

Las páginas enlazadas desde los menús institucionales están disponibles en Yii2
y las rutas PHP antiguas redirigen internamente a sus equivalentes protegidos.
Los informes todavía requieren validación de esquema y consultas contra las
instancias reales de SQL Server. Aprobados/reprobados y repitentes permiten
descargar PDF, Excel (.xlsx) y CSV desde el formulario; las descargas se habilitan
al seleccionar carrera, gestión y modalidad. No se realizan cambios de esquema
ni de datos.
