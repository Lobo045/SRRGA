# Seguridad del Sistema — SIPIDGRC

## Resumen de Capas de Seguridad

El sistema implementa seguridad en múltiples capas:

1. **Validación de entradas** en el login (`auth.php`)
2. **Monitoreo de IPs** y detección de comportamiento anómalo
3. **Contadores de errores** con bloqueo progresivo
4. **Detección de sesiones inactivas**
5. **Encriptación** de IDs y datos sensibles en formularios y URLs
6. **Control de acceso por nivel** en cada página protegida

---

## 1. Validación de Entradas en Login

**Archivo:** [auth.php](../auth.php)

Antes de consultar la base de datos, `auth.php` aplica estas validaciones:

| Validación | Detalle |
|---|---|
| Campos no vacíos | Verifica que `username` y `password` tengan valor |
| Longitud de usuario | Entre 6 y 19 caracteres |
| Longitud de contraseña | Entre 5 y 15 caracteres |
| Caracteres permitidos (usuario) | Regex: `[a-zA-Z0-9áéíóúñÁÉÍÓÚÑ_@!#$%]` |
| Caracteres permitidos (contraseña) | Mismo regex |
| Sanitización | `remove_junk()` aplica `htmlspecialchars` + `strip_tags` |

Si cualquier validación falla → se registra un evento y se redirige a `index.php`.

---

## 2. Sistema de Monitoreo de IPs

**Archivos:** `0-libs_login/php/` y `RC/libs/php/`

### `monitoring.php`
Registra cada acceso al sistema con:
- Dirección IP del cliente
- Fecha y hora
- Navegador y sistema operativo detectados
- Usuario (si está autenticado)

Los logs se guardan en archivos de texto organizados por fecha:
```
0-Report/Monitoring/DD-MM-YYYY/[IP].txt
```

### `b_ip_data.php` / `b_ip_data_validate.php`
- `b_ip_data.php` — escribe datos de la IP actual en el log
- `b_ip_data_validate.php` — valida si la IP está en la lista de bloqueadas antes de procesar cualquier petición

Si la IP está bloqueada → redirige a `403.php` automáticamente.

### Bloqueo de IPs

La función `block_log($IP, $data_01, $data_02)` en [0-includes_login/data.php](../0-includes_login/data.php) inserta un registro en la tabla `0_block_log`:

```php
block_log($_SERVER['REMOTE_ADDR'], $dato1, $dato2);
```

---

## 3. Contadores de Errores de Login

**Archivos:** `0-libs_login/php/count_v_err*.php`

El sistema lleva contadores separados por IP y por usuario para detectar intentos de fuerza bruta:

| Archivo | Descripción |
|---|---|
| `count_v_err.php` | Incrementa el contador de error por IP |
| `count_v_err_validate.php` | Valida si el contador de IP ha superado el límite |
| `count_v_err_user.php` | Incrementa el contador de error por usuario |
| `count_v_err_user_validate.php` | Valida si el contador por usuario ha superado el límite |

**Cuándo se activan:**

- `count_v_err.php` — cuando el username o password tienen caracteres inválidos (intento con caracteres no permitidos)
- `count_v_err_user.php` — cuando las credenciales no coinciden en la BD (usuario/contraseña incorrectos)

Al superar el límite de intentos → la IP o el usuario queda bloqueado temporalmente y se redirige a `403.php`.

---

## 4. Detección de Sesiones Inactivas

**Archivos:** `0-libs_login/php/count_v_idle*.php`

| Archivo | Descripción |
|---|---|
| `count_v_idle.php` | Registra evento de sesión inactiva/cerrada |
| `count_v_idle_validate.php` | Verifica el estado de inactividad por sesión |
| `count_v_idle_ip.php` | Registra inactividad por IP |
| `count_v_idle_ip_validate.php` | Verifica inactividad por IP |

La función `isLoginSessionExpired()` en `functions.php` verifica si la sesión ha expirado basándose en `$_SESSION['loggedin_time']`:

```php
function isLoginSessionExpired() {
    $login_session_duration = 5; // segundos (configurar según necesidad)
    if (isset($_SESSION['loggedin_time']) && isset($_SESSION['user_id'])) {
        if ((time() - $_SESSION['loggedin_time']) > $login_session_duration) {
            return true;
        }
    }
    return false;
}
```

> **Nota:** El valor `$login_session_duration = 5` es el valor del archivo fuente actual. Ajustar este valor según la política de seguridad del sistema.

---

## 5. Encriptación de Datos

**Archivo:** [RC/includes/functions.php](../RC/includes/functions.php)

El sistema usa **OpenSSL** con múltiples esquemas de encriptación según el contexto:

### `encri_d_block($str)` / `decri_d_block($str)`

Encriptación general de bloques de datos. Usa la constante `CIPV_C_4` como cipher y `ENCK_C_4` como clave.

```php
$cifrado   = encri_d_block($valor);
$descifrado = decri_d_block($cifrado);
```

**Uso:** Encriptación de IDs y datos sensibles en el sistema.

---

### `spec_cha_e($str)` / `spec_cha_d($str)`

Encriptación segura para uso en **URLs**. Reemplaza caracteres problemáticos (`+`, `=`, `/`) por equivalentes seguros para URL (`-`, `,`, `_`). Usa `CIPV_C_2` / `ENCK_C_2`.

```php
$id_url     = spec_cha_e($id);          // Encriptar para poner en URL
$id_real    = spec_cha_d($_GET['id']);  // Desencriptar desde URL
```

**Uso:** Pasar IDs en parámetros GET sin exponer valores reales.

---

### `encri_d_form($str)` / `decri_d_form($str)`

Encriptación para datos en **formularios HTML** (campos hidden). Usa `CIPV_C_3` / `ENCK_C_3`.

```php
// En el formulario:
<input type="hidden" name="id" value="<?= encri_d_form($id) ?>">

// Al procesar:
$id = decri_d_form($_POST['id']);
```

**Uso:** Ocultar IDs en campos hidden de formularios para evitar manipulación.

---

### Constantes de Encriptación

Las constantes `CIPV_C_*` (cipher) y `ENCK_C_*` (key) se definen en `RC/includes/config.php`. Hay 4 juegos independientes:

| Juego | Cipher Const | Key Const | Usado en |
|---|---|---|---|
| 1 | `CIPV_C_1` | `ENCK_C_1` | Reservado |
| 2 | `CIPV_C_2` | `ENCK_C_2` | URLs (`spec_cha_e/d`) |
| 3 | `CIPV_C_3` | `ENCK_C_3` | Formularios (`encri_d_form/d`) |
| 4 | `CIPV_C_4` | `ENCK_C_4` | Bloques generales (`encri_d_block/d`) |

---

## 6. Control de Acceso por Nivel

**Función:** `page_require_level($nivel)` en [0-includes_login/data.php](../0-includes_login/data.php)

Cada página protegida llama esta función al inicio:

```php
require_once('includes/load.php');
page_require_level(2); // Solo niveles <= 2 pueden acceder
```

La función verifica en orden:
1. El usuario está activo (`status = '1'`)
2. Hay sesión activa
3. El grupo del usuario está activo (`group_status = '1'`)
4. El `user_level` del usuario es `<=` al nivel requerido

Si cualquier condición falla → redirige con mensaje de error.

---

## 7. Sanitización de Entradas

**Función:** `remove_junk($str)` en `functions.php`

```php
function remove_junk($str) {
    $str = nl2br($str);
    $str = htmlspecialchars(strip_tags($str, ENT_QUOTES));
    return $str;
}
```

Elimina etiquetas HTML y escapa caracteres especiales. Se aplica a **todos** los datos de entrada antes de mostrarlos o procesarlos.

**Función:** `real_escape($str)` — escapa cadenas para uso en SQL con `mysqli_real_escape_string`. La clase `MySqli_DB` también expone `$db->escape($str)` que hace lo mismo.

---

## 8. Logs Generados

| Ruta | Contenido |
|---|---|
| `0-Report/Monitoring/` | Accesos por IP, organizados por fecha `DD-MM-YYYY/` |
| `0-Report/Block-Auth/` | Intentos de autenticación bloqueados |
| `0-Report/Wrong/` | Errores y rechazos del sistema |
| `RC/0-Report/` | Logs de monitoreo del módulo RC |
| Tabla `user_log` | Registro de logins exitosos y fallidos con IP, OS, navegador |
| Tabla `0_block_log` | IPs bloqueadas por el sistema |
| Tabla `log_db` | Operaciones registradas en la base de datos |
