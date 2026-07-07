# Base de Datos — SIPIDGRC

## Conexión

La conexión a la base de datos se realiza mediante la clase `MySqli_DB`, instanciada globalmente como `$db` al cargar `RC/includes/database.php`.

```php
$db = new MySqli_DB();
```

Las credenciales se definen como constantes en `RC/includes/config.php`:

```php
define('DB_HOST', ...);
define('DB_NAME', ...);
define('DB_USER', ...);
define('DB_PASS', ...);
```

> Las constantes de encriptación (`CIPV_C_*`, `ENCK_C_*`) también se definen en `config.php`.

---

## Clase `MySqli_DB`

**Archivo:** [RC/includes/database.php](../RC/includes/database.php)

| Método | Descripción |
|---|---|
| `db_connect()` | Abre la conexión con manejo de excepciones |
| `db_disconnect()` | Cierra la conexión |
| `query($sql)` | Ejecuta una consulta; muere con mensaje de error si falla |
| `fetch_assoc($result)` | Retorna una fila como array asociativo |
| `fetch_array($result)` | Retorna una fila como array mixto |
| `fetch_object($result)` | Retorna una fila como objeto |
| `num_rows($result)` | Número de filas del resultado |
| `insert_id()` | ID del último INSERT |
| `affected_rows()` | Filas afectadas por el último UPDATE/DELETE |
| `escape($str)` | Escapa una cadena para uso seguro en SQL |
| `while_loop($result)` | Retorna todos los resultados como array de arrays |

**Uso típico:**

```php
global $db;
$result = $db->query("SELECT * FROM users WHERE id = '{$db->escape($id)}'");
$user   = $db->fetch_assoc($result);
```

---

## Funciones de Abstracción (data.php / sql.php)

**Archivo:** [0-includes_login/data.php](../0-includes_login/data.php)

| Función | Descripción |
|---|---|
| `find_all($table)` | Retorna todos los registros de una tabla |
| `find_by_id($table, $id)` | Busca un registro por su `id` |
| `find_by_sql($sql)` | Ejecuta SQL arbitrario y retorna array de resultados |
| `tableExists($table)` | Verifica si una tabla existe en la BD |

---

## Tablas Principales

### `users` — Usuarios del sistema

| Columna | Tipo | Descripción |
|---|---|---|
| `id` | INT | Clave primaria |
| `username` | VARCHAR | Nombre de usuario (case-sensitive en login) |
| `password` | VARCHAR | SHA1 de la contraseña |
| `name` | VARCHAR | Nombre completo |
| `user_level` | INT | Nivel jerárquico (menor = más permisos) |
| `user_dept` | VARCHAR | Departamento/área del usuario |
| `user_enc` | VARCHAR | Cargo o encargado específico |
| `status` | ENUM('0','1') | `'1'` activo, `'0'` inactivo |
| `us_online` | ENUM('0','1') | `'1'` si hay sesión activa |
| `last_login` | DATETIME | Fecha/hora del último login |
| `last_ip` | VARCHAR | Última IP registrada |

---

### `user_log` — Registro de actividad de usuarios

| Columna | Tipo | Descripción |
|---|---|---|
| `id` | INT | Clave primaria |
| `id_user` | INT | FK a `users.id` (0 = intento fallido) |
| `ip` | VARCHAR | IP de la petición |
| `log` | VARCHAR | Descripción del evento (`'Ingresa: username'` o `'Error: ...'`) |
| `os_log` | VARCHAR | Código de sistema operativo |
| `bro_log` | VARCHAR | Código de navegador |
| `agent_log` | TEXT | User-Agent completo |
| `session` | VARCHAR | ID de sesión PHP |
| `last_mov` | DATETIME | Fecha/hora del registro |

---

### `user_groups` — Grupos y niveles de usuario

| Columna | Tipo | Descripción |
|---|---|---|
| `id` | INT | Clave primaria |
| `group_name` | VARCHAR | Nombre del grupo/nivel |
| `group_status` | ENUM('0','1') | `'1'` activo, `'0'` desactivado |

---

### `0_block_log` — Registro de IPs bloqueadas

| Columna | Tipo | Descripción |
|---|---|---|
| `id` | INT | Clave primaria |
| `ip` | VARCHAR | Dirección IP bloqueada |
| `doc_01` | VARCHAR | Primer dato de contexto |
| `doc_02` | VARCHAR | Segundo dato de contexto |
| `block` | ENUM('0','1') | `'1'` = bloqueada |
| `first_mov` | DATETIME | Fecha del primer bloqueo |
| `last_mov` | DATETIME | Fecha del último evento |

---

### `log_db` — Log de operaciones en base de datos

| Columna | Tipo | Descripción |
|---|---|---|
| `id_log` | INT | Clave primaria |
| `name_log` | VARCHAR | Nombre del log/evento |
| `name_gene` | VARCHAR | Nombre genérico de la operación |
| `pro_code` | VARCHAR | Código de producto/proceso |
| `us_log` | INT | FK a `users.id` |
| `last_log` | DATETIME | Fecha/hora del registro |

---

### `cont_doc` — Control de documentos

Tabla principal para el módulo de Almacén (`10-Alma.php`). Registra los documentos recibidos, procesados y almacenados.

---

### `rc_alm_form` — Formatos de Almacén

Registros de los formatos documentales gestionados por el módulo de Almacén. El prefijo `rc_alm_` es la convención de este módulo.

---

### Tablas de Catálogos

| Tabla | Descripción |
|---|---|
| `os_list` | Lista de sistemas operativos (id → nombre) |
| `brow_list` | Lista de navegadores (id → nombre) |
| `ocupations` / similar | Catálogo de ocupaciones (usado en inhumaciones) |
| `scholarity` / similar | Catálogo de escolaridades |
| `dependencies` | Catálogo de dependencias o instituciones |
| `places` | Catálogo de lugares con campos `place`, `pla_ofi_ubi`, `active` |

---

## Convenciones de Nomenclatura

| Convención | Descripción |
|---|---|
| Prefijo `rc_alm_` | Tablas del módulo Almacén |
| Prefijo `rc_brig_` | Tablas del módulo Brigadas |
| Prefijo `rc_sum_` | Tablas del módulo Suministros — ver [08-MODULO-SUMINISTROS.md](08-MODULO-SUMINISTROS.md) |
| Campo `active` | `'1'` = activo, `'0'` = inactivo en casi todas las tablas de catálogo |
| Campo `id` | Clave primaria auto-incremental en todas las tablas |
| Fechas en `DATETIME` | Formato `YYYY-MM-DD HH:MM:SS` generado por `make_date()` |

---

## Consulta de Ejemplo

```php
// Obtener todos los usuarios activos ordenados por nombre
$sql = "SELECT * FROM users WHERE active = '1' ORDER BY name ASC";
$users = find_by_sql($sql);

foreach ($users as $user) {
    echo $user['name'];
}
```

---

## Zona Horaria en Base de Datos

Todas las fechas se generan con `make_date()`:

```php
function make_date() {
    return strftime("%Y-%m-%d %H:%M:%S", time());
}
```

La zona horaria del servidor está configurada en `RC/includes/load.php` como `America/Chihuahua`. Asegurarse de que el servidor MySQL tenga configurada la misma zona horaria para evitar desfases.
