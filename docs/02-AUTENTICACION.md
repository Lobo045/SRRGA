# Autenticación y Sesiones — SIPIDGRC

## Flujo Completo de Login

```
[Navegador]
     │
     ▼
index.php
  ├── Si ya hay sesión activa → redirect('RC/', false)
  └── Si no → muestra formulario de login
     │
     ▼ POST (username, password, user_level)
auth.php
  ├── Valida campos no vacíos
  ├── Valida longitud: username (6–19 chars), password (5–15 chars)
  ├── Valida caracteres permitidos con regex
  │     Permitido: [a-zA-Z0-9áéíóúñÁÉÍÓÚÑ_@!#$%]
  ├── Llama authenticate($username, $password)
  │     └── SHA1(password) vs tabla `users`
  ├── Llama validate($user_id)
  │     └── Verifica campo `status` = '1'
  ├── Verifica si el usuario ya tiene otra sesión activa (`us_online = 1`)
  │     └── Si la IP es diferente → cierra la sesión anterior
  ├── Registra el login: updateLastLogIn(), use_login(), use_online()
  └── redirect('clasificar', false)
     │
     ▼
clasificar.php
  ├── Lee user_dept del usuario logueado
  ├── Si dept vacío o '0' → redirect('logout', false)
  └── redirect('./RC', false)
     │
     ▼
RC/index.php → RC/home.php (dashboard)
```

---

## Archivos Involucrados

| Archivo | Rol |
|---|---|
| `index.php` | Muestra el formulario de login |
| `auth.php` | Valida credenciales y crea la sesión |
| `clasificar.php` | Enruta al usuario según su departamento |
| `logout.php` | Destruye la sesión y marca el usuario como offline |
| `0-includes_login/session.php` | Clase `Session` |
| `0-includes_login/data.php` | Funciones `authenticate()`, `current_user()`, `page_require_level()` |
| `0-includes_login/functions.php` | `remove_junk()`, `get_browser_name()`, `get_os_name()` |

---

## Clase `Session`

**Archivo:** [0-includes_login/session.php](../0-includes_login/session.php)

```php
class Session {
    public $msg;
    private $user_is_logged_in = false;

    public function login($user_id)       // Guarda user_id en $_SESSION
    public function logout()              // Elimina user_id de $_SESSION
    public function isUserLoggedIn()      // Retorna bool
    public function msg($type, $msg)      // Guarda mensajes flash en sesión
    private function flash_msg()          // Recupera y limpia mensajes flash
}
```

**Tipos de mensaje flash:**

| Código corto | Tipo Bootstrap |
|---|---|
| `'d'` | `danger` (error) |
| `'i'` | `info` |
| `'w'` | `warning` |
| `'s'` | `success` |

**Uso típico:**

```php
$session->msg('s', 'Bienvenido.');
$session->msg('d', 'Nombre de usuario y/o contraseña incorrecto.');
echo display_msg($session->msg());
```

---

## Funciones Clave de Autenticación

**Archivo:** [0-includes_login/data.php](../0-includes_login/data.php)

### `authenticate($username, $password)`
Busca el usuario en la tabla `users` por `username` (case-sensitive con `LIKE BINARY`), compara `sha1($password)` con el campo `password`. Retorna el `id` del usuario si es correcto, o `false`.

### `validate($user_id)`
Consulta el campo `status` del usuario. Retorna `'1'` si está activo, `'0'` si está inactivo.

### `current_user()`
Obtiene el array completo del usuario actual desde `$_SESSION['user_id']`. Usa caché estático para no repetir la consulta en la misma petición.

### `page_require_level($require_level)`
Verifica que el usuario tenga el nivel de acceso requerido para ver una página. Redirige a `index.php` si no está logueado, o a `home.php` si no tiene permiso.

```php
// En cada página protegida:
page_require_level(2); // Solo usuarios con user_level <= 2
```

### `updateLastLogIn($user_id)`
Actualiza el campo `last_login` en la tabla `users` con la fecha/hora actual.

### `use_online($user_id)` / `use_offline($user_id)`
Actualiza el campo `us_online` a `'1'` o `'0'` y registra la IP actual (`last_ip`).

### `use_login($user_id, $username, $osname, $browser, $sessionlog)`
Inserta un registro en la tabla `user_log` con IP, sistema operativo, navegador y session_id.

### `use_logerr($username, $osname, $browser, $sessionlog)`
Inserta un registro de error en `user_log` con `id_user = 0`.

---

## Sistema de Roles y Permisos

Los permisos se controlan mediante tres campos en la tabla `users`:

| Campo | Descripción |
|---|---|
| `user_level` | Nivel jerárquico del usuario (número). Menor = más permisos |
| `user_dept` | Departamento/área al que pertenece (determina enrutamiento en `clasificar.php`) |
| `user_enc` | Encargado / cargo específico del usuario |

La función `page_require_level($nivel)` verifica:
```
user_level <= $nivel_requerido → acceso permitido
```

La tabla `user_groups` define los grupos de nivel con campos `group_name` y `group_status`.

---

## Cierre de Sesión

**Archivo:** [logout.php](../logout.php)

1. Llama `use_offline($user_id)` — marca al usuario como offline en BD
2. Llama `$session->logout()` — elimina `$_SESSION['user_id']`
3. Destruye la sesión PHP completa
4. Redirige a `index.php`

---

## Detección de Sesión Duplicada

En `auth.php`, después de autenticar correctamente, el sistema verifica:

```php
if ($last_ip !== $ip_now && $online === '1') {
    // El usuario ya está conectado desde otra IP
    // → se cierra la sesión anterior y se muestra un mensaje
    use_offline($user_id);
    session_destroy();
    redirect('./', false);
}
```

Si la IP es la misma o el usuario no está online, el login procede normalmente.

---

## Detección de Navegador y Sistema Operativo

Las funciones `get_browser_name()` y `get_os_name()` en `functions.php` analizan el `HTTP_USER_AGENT` y retornan un código numérico que se guarda en `user_log`.

**Códigos de navegador:**

| Código | Navegador |
|---|---|
| `1` | Internet Explorer |
| `2` | Edge |
| `3` | Chrome |
| `4` | Safari |
| `5` | Firefox |
| `6` | Opera |
| `7` | Mobile Safari |

**Códigos de sistema operativo:**

| Código | SO |
|---|---|
| `1` | Windows (genérico) |
| `2–7` | Windows XP / Vista / 7 / 8 / 8.1 / 10 |
| `50` | Linux |
| `51` | Ubuntu |
| `100` | macOS |
| `150–250` | iPhone / iPad / iPod |
| `300` | Android |
