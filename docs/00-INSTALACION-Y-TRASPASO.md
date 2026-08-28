# Instalación y Traspaso — SRRGA / SIPIDGRC

Guía para levantar el sistema en una máquina nueva. Escrita para el traspaso de
Agosto 2026. Léela completa antes de empezar.

> **Resumen en 6 pasos**
> 1. Instalar XAMPP en `C:\Servidor` (misma ruta que la máquina anterior).
> 2. Clonar el repo en `C:\Servidor\htdocs\SRRGA`.
> 3. `composer install` en la raíz y en `RC/`.
> 4. Copiar `deploy/.env` a `C:\Servidor\.env`.
> 5. Crear el usuario MySQL e importar `db/rc_rep.sql.gz`.
> 6. Ajustar `php.ini`, reiniciar Apache y entrar a `http://localhost/SRRGA/`.

---

## 1. Software base

Todo el stack corre sobre un **XAMPP** que fue instalado/renombrado a `C:\Servidor`
(por eso las rutas dicen `C:\Servidor` y no `C:\xampp`).

| Componente | Versión exacta en la máquina anterior | Notas |
|---|---|---|
| Apache | El que trae XAMPP | `DocumentRoot "C:/Servidor/htdocs"`, `ServerName localhost:80` |
| PHP | **7.4.25** VC15 x64 Thread Safe | El código es PHP 7.x; no probado en 8.x |
| MariaDB / MySQL | La que trae XAMPP | Puerto 3306 |
| phpMyAdmin | Incluido en XAMPP | Para importar la base |
| Composer | Cualquier versión reciente | Para `vendor/` |
| Python | *(opcional)* | Ver sección 9 — función incompleta, se puede ignorar |

### Recomendación fuerte sobre la ruta

Instala XAMPP en **`C:\Servidor`** exactamente. Todo asume esa ruta:
`DocumentRoot`, el `.env` (ver paso 4) y las rutas internas. Si usas otra ruta vas
a tener que corregir varias cosas a mano.

> Dato curioso: `C:\Servidor\mysql\data\my.ini` todavía dice
> `datadir=c:/xampp/mysql/data`. Funciona igual porque XAMPP arranca MySQL con la
> ruta correcta desde `mysql_start.bat`, pero no te confundas si lo ves.

### Extensiones de PHP requeridas (`php.ini`)

```
extension=mysqli
extension=pdo_mysql
extension=openssl        (php_openssl.dll)
extension=curl
extension=fileinfo
extension=gd2
extension=mbstring
extension=exif
extension=zip
extension=bz2
extension=gettext
extension=ftp             (php_ftp.dll)
```

### Valores de `php.ini` que NO son el default y hay que replicar

```ini
max_execution_time = 120
memory_limit       = 512M
post_max_size      = 200M
upload_max_filesize= 200M
date.timezone      = "America/Chihuahua"
```

Las cargas masivas de registros por Excel y la generación de PDF/Excel necesitan
estos valores altos. Si los dejas en default, esas funciones truenan.

---

## 2. El código

El repositorio privado es **`github.com/Lobo045/SRRGA`**.

- Verificar que el repo esté marcado como **privado** en GitHub.
- Agregar a la siguiente persona como **colaborador** (Settings → Collaborators).
  El repo está bajo una cuenta personal (`Lobo045`); considerar moverlo a una
  cuenta/organización institucional cuando se pueda.

```bash
cd C:\Servidor\htdocs
git clone https://github.com/Lobo045/SRRGA.git
```

El proyecto debe quedar en `C:\Servidor\htdocs\SRRGA`.

---

## 3. Dependencias de Composer

`vendor/` **no** está en el repo (se regenera). Hay dos:

```bash
cd C:\Servidor\htdocs\SRRGA
composer install

cd RC
composer install
```

Esto crea:
- `vendor/` en la raíz (phpspreadsheet).
- `RC/libs/composer/vendor/` (dompdf, phpdotenv, phpspreadsheet, open-sans).

> `RC/composer.json` y `RC/libs/composer/composer.json` son el mismo proyecto de
> dependencias; el `composer install` de `RC/` instala dentro de
> `RC/libs/composer/vendor/`. Si `composer install` en `RC/` no encuentra el
> `composer.json`, córrelo desde `RC/libs/composer/`.

Paquetes clave: `dompdf/dompdf ^2.0`, `phpoffice/phpspreadsheet ^1.30`,
`vlucas/phpdotenv ^5.5`.

---

## 4. El archivo `.env` (credenciales + llaves de encriptación)

**Este es el archivo más importante del traspaso.**

- En el repo viene una copia en **`deploy/.env`**.
- Hay que copiarlo a **`C:\Servidor\.env`** — es decir, la carpeta que
  *contiene* a `htdocs`, **fuera** del proyecto.

```bash
copy C:\Servidor\htdocs\SRRGA\deploy\.env  C:\Servidor\.env
```

### Por qué esa ruta

El código lo carga con phpdotenv así:

- `0-includes_login/data_c.php` → `Dotenv::createImmutable('./../../')`
- `RC/includes/data_c.php` → `Dotenv::createImmutable('./../../../')`

Ambas rutas, resueltas desde el script de entrada de Apache, apuntan a
`C:\Servidor\`. Si instalas XAMPP en otra ruta, el `.env` va en
`<raíz>\.env` (la carpeta que contiene `htdocs`), no dentro del proyecto.

### Qué contiene

| Clave | Uso |
|---|---|
| `H_C_1` `U_C_1` `P_C_1` `N_C_1` | Base de datos **local** `rc_rep` (host `localhost`, usuario `RC_REP`) |
| `H_C_2` `U_C_2` `P_C_2` `N_C_2` | Base de datos **remota** `servi559_registrocivil` en `174.136.25.195` |
| `C_V_1..4` | Algoritmos de cifrado (`AES-256-CBC`, `ARIA-128-CBC`) — `CIPV_C_*` |
| `E_K_1..4` | **Llaves de encriptación** — `ENCK_C_*` |

> ⚠️ **Las llaves `E_K_1..4` son irremplazables.** Varias columnas de la base
> están encriptadas con `openssl_encrypt` usando estas llaves. Si se pierden o se
> cambian, esos datos quedan ilegibles para siempre. Copia el `.env` tal cual.

---

## 5. Bases de datos

### 5.1 Base local `rc_rep` (SÍ se migra)

Viene un respaldo comprimido en **`db/rc_rep.sql.gz`** (177 tablas, ~142 MB
descomprimido).

**Crear el usuario y la base** (desde phpMyAdmin o consola MySQL como root):

```sql
CREATE DATABASE rc_rep CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
CREATE USER 'RC_REP'@'localhost' IDENTIFIED BY '<ver P_C_1 en el .env>';
GRANT ALL PRIVILEGES ON rc_rep.* TO 'RC_REP'@'localhost';
FLUSH PRIVILEGES;
```

**Importar el respaldo:**

```bash
# Git Bash:
gunzip -c db/rc_rep.sql.gz | "C:/Servidor/mysql/bin/mysql.exe" -u root -p rc_rep
```

O con phpMyAdmin: descomprime el `.gz` y sube el `.sql` a la base `rc_rep`.

### 5.2 Base remota `servi559_registrocivil` (NO se migra)

Vive en un hosting externo: **`174.136.25.195`** (usuario
`servi559_administrador_rc`, base `servi559_registrocivil`). La máquina nueva solo
necesita **poder conectarse por red** a ese servidor en el puerto 3306:

- Que el firewall de la máquina/red permita salida a `174.136.25.195:3306`.
- Que el hosting tenga en su whitelist la **IP pública nueva** (la IP de esta
  máquina probablemente esté autorizada; hay que dar de alta la de la máquina
  nueva con el proveedor del hosting).

Si esa conexión falla, los módulos que consultan la base remota (`*_C_2`) van a
dar error, pero el resto del sistema sigue funcionando.

---

## 6. Archivos que NO están en git y la app necesita

`.gitignore` excluye carpetas pesadas. Las **esenciales para que la interfaz
cargue** ahora se incluyen en el repo (se les quitó el ignore):

| Carpeta | Tamaño | Para qué |
|---|---|---|
| `RC/M/` | ~81 MB | Tema AdminLTE (todo el layout del sistema) |
| `RC/libs/css/` | ~21 MB | Hojas de estilo e íconos de la app |
| `RC/libs/images/` | ~38 MB | Imágenes de la interfaz |
| `RC/libs/signature/` | ~0.5 MB | Componente de firma |
| `RC/libs/audio/` | ~0.9 MB | Sonidos de notificación |
| `0-libs_login/images/` | ~12 MB | Pantalla de login |
| `0-libs_login/css/*` (sueltos) | — | `bootstrap.min.css`, `main.css`, etc. del login |

**Carpetas que siguen fuera del repo** (se copian aparte solo si se quiere
histórico, no son necesarias para que arranque):

| Carpeta | Tamaño aprox. | Contenido |
|---|---|---|
| `RC/uploads/` | ~204 MB | Documentos subidos por usuarios |
| `RC/videos/`, `RC/libs/video/` | ~590 MB | Videos de capacitación |
| `0-Report/`, `RC/0-Report/` | ~6 MB | Logs de seguridad (se regeneran solos) |

Si necesitas los `uploads` históricos, cópialos por USB/FTP desde la máquina
anterior a la misma ruta. Si no, crea las carpetas vacías (ver paso 7).

---

## 7. Carpetas con permiso de escritura

El usuario de Apache debe poder escribir en:

```
RC/uploads/          (crear si no existe)
RC/uploads/... (subcarpetas por módulo — se crean solas o cópialas del original)
0-Report/            (crear vacía)
RC/0-Report/         (crear vacía)
0-Imagenes/
RC/libs/signature/
```

En Windows con XAMPP normalmente no hay que tocar permisos NTFS; con solo crear
las carpetas basta.

---

## 8. Apache y acceso

- No hay virtual host dedicado. Se sirve desde el htdocs por defecto.
- `DocumentRoot "C:/Servidor/htdocs"` en `C:\Servidor\apache\conf\httpd.conf`.
- URL de entrada: **`http://localhost/SRRGA/`** → `index.php` (login).

Flujo: `index.php` → `auth.php` → `clasificar.php` → `RC/` → `RC/home.php`.

Después de tocar `php.ini` o `httpd.conf`, reiniciar Apache desde
`xampp-control.exe` o `C:\Servidor\apache_stop.bat` + `apache_start.bat`.

---

## 9. Componente Python (opcional / incompleto)

`RC/10-predictor_py.php` hace `shell_exec('python predictor.py ...')`, pero
**`predictor.py` no existe en el repo**. La función `prediccionPython()` no está
en uso productivo. Se puede ignorar en el traspaso. Si algún día se retoma, hará
falta instalar Python y colocar `predictor.py` en `RC/`.

---

## 10. Servicios de XAMPP que se pueden apagar

XAMPP trae FileZilla FTP y Mercury Mail. No hay evidencia de que la app los use
directamente (no se encontró `mail()` ni PHPMailer en el código). Se pueden dejar
detenidos. Solo Apache + MySQL son necesarios.

---

## 11. Checklist final

- [ ] XAMPP instalado en `C:\Servidor`, Apache + MySQL levantan.
- [ ] `php -v` → 7.4.x, extensiones de la sección 1 activas.
- [ ] `php.ini` con los valores altos de la sección 1.
- [ ] Repo clonado en `C:\Servidor\htdocs\SRRGA`.
- [ ] `composer install` en raíz y en `RC/` sin errores.
- [ ] `C:\Servidor\.env` existe (copiado de `deploy/.env`).
- [ ] Usuario MySQL `RC_REP` creado con la contraseña del `.env`.
- [ ] `db/rc_rep.sql.gz` importado en la base `rc_rep`.
- [ ] Prueba de red a `174.136.25.195:3306` (base remota) + IP dada de alta en el hosting.
- [ ] Carpetas de escritura creadas (`RC/uploads/`, `0-Report/`, `RC/0-Report/`).
- [ ] `http://localhost/SRRGA/` muestra el login y se puede entrar con un usuario real.
- [ ] Probar: generar un PDF, exportar un Excel, subir un archivo, abrir un módulo remoto.

---

## 12. Notas de seguridad para después del traspaso

Cuando la persona que se va ya no deba tener acceso:

- Quitar su acceso al repo de GitHub (o transferir el repo).
- **Rotar la contraseña de la base local** `RC_REP` (cambiarla en MySQL y en el `.env`).
- **Rotar credenciales de la base remota** con el proveedor del hosting.
- **NO** cambiar las llaves `E_K_1..4` sin un plan de re-encriptado de datos.
- Considerar sacar `deploy/.env` y `db/*.sql.gz` del repo una vez hecho el traspaso
  (siguen quedando en el historial de git: `git filter-repo` si se quiere limpiar).
