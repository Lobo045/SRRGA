# Documentación Técnica — SIPIDGRC

Sistema Integral de Procesos Institucionales... del Registro Civil (SRRGA). Aplicación PHP procedural, sin framework, para la gestión operativa del Registro Civil: recepción y control de formatos de actas (Almacén/oficialías), suministros, equipos, digitalización, brigadas, inhumaciones, juzgados y módulos judiciales especializados.

> Este documento consolida y reemplaza los documentos técnicos previos (`01` a `08`). El manual de usuario del módulo de Suministros (`09-MANUAL-USUARIO-SUMINISTROS.md`) se mantiene aparte — es contenido orientado al usuario final, no técnico — y servirá de referencia de estilo para un futuro manual de usuario general del sistema.

---

## Índice

1. [Arquitectura](#1-arquitectura)
2. [Autenticación y Sesiones](#2-autenticación-y-sesiones)
3. [Módulos del Sistema](#3-módulos-del-sistema)
4. [Base de Datos](#4-base-de-datos)
5. [Seguridad](#5-seguridad)
6. [Módulo 12 — Suministros (detalle técnico)](#6-módulo-12--suministros-detalle-técnico)

---

## 1. Arquitectura

### 1.1 Resumen

El sistema sigue un patrón **procedural con OOP selectivo**, basado en **includes**. No usa un framework MVC formal; cada página PHP es un script independiente que incluye un archivo de bootstrap (`load.php`) que carga todo el entorno necesario.

### 1.2 Estructura de Carpetas

```
SRRGA/
│
├── 0-includes_login/          # Núcleo del sistema de autenticación
│   ├── load.php               # Bootstrap del login: carga todo el entorno
│   ├── config.php             # Credenciales de BD (variables ofuscadas)
│   ├── data_c.php             # Helpers de conexión/caché
│   ├── functions.php          # Funciones utilitarias globales
│   ├── session.php            # Clase Session (login/logout/mensajes flash)
│   ├── reserve.php            # Funciones reservadas del sistema
│   └── data.php               # Funciones CRUD y autenticación
│
├── 0-layouts_login/           # Plantillas HTML del login
│   └── header-intro.php       # Header de la página de login
│
├── 0-libs_login/              # Librerías de seguridad del login
│   ├── php/                   # Scripts de monitoreo y bloqueo
│   │   ├── monitoring.php     # Registro de acceso por IP/usuario
│   │   ├── b_ip_data.php      # Logging de datos de IP
│   │   ├── count_v_err*.php   # Contadores de errores de login
│   │   ├── count_v_idle*.php  # Detección de sesiones inactivas
│   │   └── val_corr_user.php  # Validación de usuario
│   └── composer/vendor/       # Autoloader y dependencias Composer del login
│
├── 0-Imagenes/                # Imágenes y recursos estáticos del sistema
├── 0-Report/                  # Logs del sistema de monitoreo de acceso
│   ├── Block-Auth/            # Registros de intentos de autenticación bloqueados
│   ├── Monitoring/            # Actividad por IP (organizado por fecha DD-MM-YYYY)
│   └── Wrong/                 # Registros de errores y rechazos
│
├── RC/                        # Aplicación principal (módulos operativos)
│   ├── index.php              # Punto de entrada del módulo RC
│   ├── home.php               # Dashboard principal con anuncios y estadísticas
│   ├── auth.php                # Autenticación interna RC
│   ├── functions.php           # Funciones RC (wrapper, helpers extra)
│   │
│   ├── includes/               # Núcleo RC: toda la lógica de negocio
│   │   ├── load.php            # Bootstrap RC: carga todos los módulos
│   │   ├── config.php          # Credenciales BD del módulo RC
│   │   ├── database.php        # Clase MySqli_DB (conexión y queries)
│   │   ├── functions.php       # Funciones utilitarias RC (encriptación, fechas, etc.)
│   │   ├── session.php         # Clase Session RC
│   │   ├── paginator.php       # Clase Paginator para paginación de resultados
│   │   ├── upload.php          # Clases de subida de archivos (Docs, Media y variantes)
│   │   ├── sql.php             # Todas las consultas SQL del sistema (~131 KB)
│   │   ├── 0-General.php       # Módulo: Usuarios, menús, catálogos generales
│   │   ├── 0-Report.php        # Módulo: Reportes generales
│   │   ├── 1-SA.php            # Módulo: Área de Soporte
│   │   ├── 5-Equip.php         # Módulo: Inventario de equipos
│   │   ├── 6-Digi.php          # Módulo: Digitalización
│   │   ├── 10-Alma.php         # Módulo: Almacén (~92 KB, ~2400 líneas, ~120 funciones)
│   │   ├── 11-Brig.php         # Módulo: Brigadas
│   │   ├── 12-Sum.php          # Módulo: Suministros
│   │   ├── 32-mod-10.php       # Módulo: Inhumaciones / Actas de defunción
│   │   ├── ¤-judgment.php      # Módulo: Juzgados
│   │   ├── ♤-Brig.php          # Módulo: Brigadas especiales
│   │   ├── Δ Θ Ψ Γ Π Ξ Ω Λ Σ ø-unknown.php + *-upload*.php   # Módulos especializados (letras griegas)
│   │   ├── bridge.php          # Puente de conexión entre módulos
│   │   ├── x-block.php         # Bloqueo de acceso interno RC
│   │   ├── g-connect.php       # Conexión externa / gateway
│   │   └── 0-Fix.php           # Correcciones y parches en caliente
│   │
│   ├── layouts/                # Plantillas HTML reutilizables (header, menu, footer, admin_menu)
│   ├── libs/                   # Assets y librerías del frontend (css, js, images, generate/PDF, signature, composer)
│   ├── uploads/                # Archivos subidos por los usuarios (docs/YYYY/MM/)
│   └── 0-Report/               # Logs de monitoreo del módulo RC
│
├── vendor/                     # Dependencias Composer globales
├── index.php                   # Punto de entrada raíz → redirige a RC/index.php
├── auth.php                    # Manejador de autenticación raíz
├── clasificar.php              # Enrutador por área/departamento del usuario
├── home.php                    # Redirección post-login
├── logout.php                  # Cierre de sesión y limpieza
├── upload.php                  # Endpoint API REST para carga de archivos
└── 403.php                     # Página de acceso denegado
```

### 1.3 Patrón Arquitectónico

**Procedural con OOP selectivo:**
- **Código procedural** para toda la lógica de páginas (add, edit, control, view).
- **Clases OOP** para infraestructura reutilizable: `MySqli_DB` (conexión y abstracción de BD), `Session` (sesión y mensajes flash), `Paginator` (paginación), `Docs`/`Media` y variantes (subida y gestión de archivos).

**Includes-based bootstrap:** cada página PHP comienza incluyendo un archivo de bootstrap:

```php
// Páginas de login (raíz)
require_once('0-includes_login/load.php');

// Páginas del módulo RC
require_once('includes/load.php');
```

El bootstrap carga en cascada: autoloader → config → functions → session → database → módulos → sql → seguridad.

### 1.4 Flujo de una Petición HTTP

```
Navegador
    │
    ▼
index.php  (detecta si hay sesión activa)
    │
    ▼
auth.php   (valida POST: usuario, contraseña, formato, longitud)
    │
    ▼
authenticate()  (SHA1, consulta tabla `users`)
    │
    ▼
clasificar.php  (lee user_dept del usuario → redirige a RC/)
    │
    ▼
RC/index.php → RC/home.php  (dashboard principal)
    │
    ▼
Página de módulo (e.g. RC/0-control_doc.php)
    │
    ├── require_once('includes/load.php')  → carga toda la app
    ├── page_require_level($nivel)         → verifica permisos
    ├── Consulta SQL desde sql.php o inline
    └── include layout (header, contenido, footer)
```

### 1.5 Convención de Nombres de Archivos

**Módulos en `RC/includes/`:**

| Prefijo | Tipo |
|---|---|
| `0-General.php`, `1-SA.php`, `5-Equip.php`... | Módulos numerados |
| `Δ`, `Θ`, `Ψ`, `Γ`, `Π`, `Ξ`, `Ω`, `Λ`, `Σ`, `ø` | Módulos con letras griegas (especializados) |
| `*-upload.php`, `*-upload-doc.php` | Manejadores de subida de archivos por módulo |

**Páginas de operación en `RC/`:**

| Patrón de nombre | Operación |
|---|---|
| `0-add_*.php` | Formulario de alta |
| `0-edit_*.php` | Formulario de edición |
| `0-control_*.php` | Vista de listado/control |
| `0-delete_*.php` | Eliminación de registro |
| `0-view_*.php` | Vista de detalle |

Dentro de un mismo módulo, es común que existan variantes históricas del mismo archivo (`_original`, `_range2`, `_evo`, `_neo`, `_copy`, `-b`, `-c`, `-d`...) — versiones sucesivas que se mantienen sin borrar mientras se valida la nueva; solo una suele estar realmente enlazada desde el menú/navegación en un momento dado. Al auditar una funcionalidad, conviene verificar desde `layouts/menu.php` o los `redirect()`/enlaces de páginas activas cuál variante está realmente en uso.

### 1.6 Zona Horaria

El sistema usa la zona horaria **America/Chihuahua**, configurada en `RC/includes/load.php`:

```php
date_default_timezone_set("America/Chihuahua");
```

### 1.7 Dependencias Composer

| Paquete | Uso |
|---|---|
| `dompdf/dompdf` | Generación de PDFs desde HTML |
| `phpoffice/phpspreadsheet` | Generación y lectura de archivos Excel |
| `masterminds/html5` | Parsing de HTML5 (requerido por dompdf) |
| `graham-campbell/result-type` | Utilidades de tipos de resultado |

Hay dos instalaciones Composer independientes:
- `0-libs_login/composer/vendor/` — para el sistema de login
- `RC/libs/composer/vendor/` — para el módulo RC (dompdf, phpspreadsheet)

---

## 2. Autenticación y Sesiones

### 2.1 Flujo Completo de Login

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

### 2.2 Archivos Involucrados

| Archivo | Rol |
|---|---|
| `index.php` | Muestra el formulario de login |
| `auth.php` | Valida credenciales y crea la sesión |
| `clasificar.php` | Enruta al usuario según su departamento |
| `logout.php` | Destruye la sesión y marca el usuario como offline |
| `0-includes_login/session.php` | Clase `Session` |
| `0-includes_login/data.php` | Funciones `authenticate()`, `current_user()`, `page_require_level()` |
| `0-includes_login/functions.php` | `remove_junk()`, `get_browser_name()`, `get_os_name()` |

### 2.3 Clase `Session`

**Archivo:** `0-includes_login/session.php`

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

### 2.4 Funciones Clave de Autenticación

**Archivo:** `0-includes_login/data.php`

| Función | Descripción |
|---|---|
| `authenticate($username, $password)` | Busca el usuario en `users` por `username` (case-sensitive, `LIKE BINARY`), compara `sha1($password)` con el campo `password`. Retorna el `id` del usuario si es correcto, o `false`. |
| `validate($user_id)` | Consulta el campo `status` del usuario. Retorna `'1'` si está activo, `'0'` si está inactivo. |
| `current_user()` | Obtiene el array completo del usuario actual desde `$_SESSION['user_id']`. Usa caché estático para no repetir la consulta en la misma petición. |
| `page_require_level($require_level)` | Verifica que el usuario tenga el nivel de acceso requerido para ver una página. Redirige a `index.php` si no está logueado, o a `home.php` si no tiene permiso. |
| `updateLastLogIn($user_id)` | Actualiza `last_login` en `users` con la fecha/hora actual. |
| `use_online($user_id)` / `use_offline($user_id)` | Actualiza `us_online` a `'1'`/`'0'` y registra la IP actual (`last_ip`). |
| `use_login($user_id, $username, $osname, $browser, $sessionlog)` | Inserta un registro en `user_log` con IP, SO, navegador y session_id. |
| `use_logerr($username, $osname, $browser, $sessionlog)` | Inserta un registro de error en `user_log` con `id_user = 0`. |

```php
// En cada página protegida:
page_require_level(2); // Solo usuarios con user_level <= 2
```

### 2.5 Sistema de Roles y Permisos

Los permisos se controlan mediante tres campos en la tabla `users`:

| Campo | Descripción |
|---|---|
| `user_level` | Nivel jerárquico del usuario (número). Menor = más permisos |
| `user_dept` | Departamento/área al que pertenece (determina enrutamiento en `clasificar.php` y control de acceso por módulo, p.ej. Suministros) |
| `user_enc` | Encargado / cargo específico del usuario |

```
user_level <= $nivel_requerido → acceso permitido   (page_require_level)
```

La tabla `user_groups` define los grupos de nivel con campos `group_name` y `group_status`.

### 2.6 Cierre de Sesión

**Archivo:** `logout.php`

1. Llama `use_offline($user_id)` — marca al usuario como offline en BD
2. Llama `$session->logout()` — elimina `$_SESSION['user_id']`
3. Destruye la sesión PHP completa
4. Redirige a `index.php`

### 2.7 Detección de Sesión Duplicada

En `auth.php`, después de autenticar correctamente:

```php
if ($last_ip !== $ip_now && $online === '1') {
    // El usuario ya está conectado desde otra IP
    use_offline($user_id);
    session_destroy();
    redirect('./', false);
}
```

Si la IP es la misma o el usuario no está online, el login procede normalmente.

### 2.8 Detección de Navegador y Sistema Operativo

`get_browser_name()` y `get_os_name()` (`functions.php`) analizan `HTTP_USER_AGENT` y retornan un código numérico guardado en `user_log`.

**Navegador:** `1` IE · `2` Edge · `3` Chrome · `4` Safari · `5` Firefox · `6` Opera · `7` Mobile Safari

**Sistema operativo:** `1` Windows (genérico) · `2–7` Windows XP/Vista/7/8/8.1/10 · `50` Linux · `51` Ubuntu · `100` macOS · `150–250` iPhone/iPad/iPod · `300` Android

---

## 3. Módulos del Sistema

Todos los módulos se cargan desde `RC/includes/load.php`. Cada módulo tiene su propio archivo de funciones en `RC/includes/` y sus páginas de operación (add/edit/control/view) directamente en `RC/`.

### 3.1 Resumen de Módulos

> Los nombres reales de los módulos numerados y de letra griega se determinaron mediante investigación de código (títulos de página, comentarios de control de acceso, nombres de tabla) — no estaban documentados previamente. Varios símbolos comparten un mismo origen de plantilla copiada (ver notas en cada módulo, §3.2).

| # | Símbolo | Archivo principal | Descripción |
|---|---|---|---|
| — | — | `0-General.php` | Gestión general: usuarios, menús, catálogos, anuncios |
| — | — | `0-Report.php` | Reportes del sistema |
| 1 | SA | `1-SA.php` | **Solicitudes de Actas** — ticketing de solicitud/captura/corrección de actas (no es "Soporte") |
| 5 | Equip | `5-Equip.php` | Inventario y control de equipos de cómputo y bienes patrimoniales |
| 6 | Digi | `6-Digi.php` | Digitalización de cajas de archivo físico |
| 10 | Alma | `10-Alma.php` | Almacén: recepción de formatos de actas, oficialías, reportes documentales |
| 11 | Brig | `11-Brig.php` | Brigadas de campo (roster interno de comisiones y personal asistente) |
| 12 | Sum | `includes/12-Sum.php` | Suministros: catálogo, pedidos, stock, distribución, requisiciones de lugares — ver [§6](#6-módulo-12--suministros-detalle-técnico) |
| 32 | Mod-10 | `32-mod-10.php` | Órdenes de inhumación/cremación (no la captura del acta de defunción en sí) |
| — | ¤ | `¤-judgment.php` | Juzgados Civiles — expediente judicial de aclaración/rectificación de actas |
| — | ♤ | `♤-Brig.php` | Solicitud/aprobación de brigadas externas (distinto del módulo 11) |
| — | Δ (Delta) | `Δ-unknown.php` + `Δ-upload-doc.php` | **Subsidios** del Registro Civil — turnado Jurídico → Atención al Usuario → Coordinación de Oficialías; plantilla original de la que se copiaron los demás módulos griegos |
| — | Θ (Theta) | `Θ-unknown.php` + `Θ-upload.php` | Gestión documental interna, Informática y Oficialía de Partes — vista "de área" (todos ven todo) |
| — | Ψ (Psi) | `Ψ-unknown.php` + `Ψ-upload.php` | **Archivo** — solicitud de documentos/actas custodiadas y solicitud de duplicidad (escalable a Informática) |
| — | Γ (Gamma) | `Γ-unknown.php` + `Γ-upload-doc.php` | **Compartido** — archivo compartido entre usuarios con permisos individuales, no es flujo de solicitud |
| — | Π (Pi) | `Π-unknown.php` + `Π-upload-doc.php` | **Jurídico** — oficios turnados con asignación en cadena, aceptación/rechazo y cierre |
| — | Ξ (Xi) | `Ξ-unknown.php` + `Ξ-upload-mod.php` | Catálogo y bitácora de mantenimiento programado de equipos/objetos |
| — | Ω (Omega) | `Ω-unknown.php` + `Ω-upload.php` (comentada) | Mini-almacén de artículos (marca/unidad) y registro de entregas |
| — | Λ (Lambda) | `Λ-unknown.php` + `Λ-upload.php` | Mismo dominio que Θ (Informática/Oficialía de Partes) — vista "personal" (cada usuario ve solo lo suyo) |
| — | Σ (Sigma) | `Σ-unknown.php` + `Σ-upload-doc.php` | Bitácora de trámites de Aclaración/Rectificación/Corrección de actas — vinculado al módulo ¤ |
| — | ø | `ø-unknown.php` | **Control de Oficios** — oficios de las Oficialías hacia el área Jurídica |

### 3.2 Detalle por Módulo

#### Módulo General (`0-General.php`)

Gestiona los datos de configuración y administración transversal:
- Usuarios del sistema (alta, baja, cambio de contraseña, roles)
- Menús dinámicos por rol y departamento
- Catálogos del sistema (ocupaciones, escolaridades, dependencias, lugares)
- Anuncios del dashboard (`home.php`)
- Glosario y conceptos

**Tablas relacionadas:** `users`, `user_groups`, `menus`, `anuncios`, `catalogs`

#### Módulo de Reportes (`0-Report.php`)

Genera reportes de actividad del sistema: acceso y uso por usuario, reportes por rango de fechas, exportación a PDF (dompdf) y Excel (phpspreadsheet).

#### Módulo 1 — Solicitudes de Actas (`1-SA.php`)

> **Corrección respecto a versiones previas de este documento:** el nombre del archivo (`SA`) no significa "Service Area" ni "Soporte" — el include opera sobre la tabla `act_process` y es en realidad el sistema de **Solicitudes de Actas**: un ticketing interno para pedir, capturar y corregir actas del Registro Civil (Nacimiento, Defunción, Matrimonio, Divorcio, Reconocimiento, Adopción). El módulo de soporte técnico/mesa de ayuda de informática (`support.php`, `alert_support.php`, `count_support.php`) es un módulo **distinto**, sin archivo `includes/N-*.php` propio: sus funciones (`sup_join_table_*`, `count_sup_open`) viven en `sql.php` y `bridge.php`, no en `1-SA.php`.

**Flujo:** un usuario del área que corresponda entra a `add_solitip.php` (hub con botones condicionados por permisos `us_per_gene`/`us_per_cap`/`us_per_corr`/`us_per_brig` del usuario) y elige un tipo de solicitud — **General** (para el público, cualquier tipo de acta), **Captura** (alta directa en libro), **Corrección** (enmienda de un registro existente) o **Brigadas** (descontinuado, redirige al módulo 11) — y dentro de eso el tipo de acta (`add_soli(N).php`, `add_soli(D).php`, `add_soli(M).php`, `add_soli(div).php`, `add_soli(R).php`, `add_soli(Ado).php`, cada una con variante `-Cap`/`-Corr`, 18 formularios en total). Cada solicitud queda como una fila en `act_process` con estatus (`solu_act`), prioridad (`prio_act`) y asignación a un área/usuario (`are_assign`/`us_assign`), visible en `solicitud.php` (bandeja general) y editable/resoluble en `edit_solicitud.php` / `rev_solicitud*.php`.

**Estatus (`solu_act`, vía tabla `status_sol`):** `1` Abierto · `2` En Proceso · `3` (revisar) · `4` Solucionado · `5` Cerrado · `6` Editado · `7` Revisar/Error.

**Páginas de operación agrupadas por función** (viven sueltas en `RC/`, no bajo prefijo `1-`; `RC/0-Limpieza/` y `RC/0-OLD/` conservan decenas de variantes históricas ya no enlazadas):

| Grupo | Ejemplos | Función |
|---|---|---|
| Menú / alta | `add_solitip.php`, `add_soli(N/D/M/div/R/Ado).php` (+ `-Cap`/`-Corr`) | Hub de tipos de solicitud y los 18 formularios de captura por tipo de acta |
| Bandeja / consulta | `solicitud.php`, `solicitud_b.php`, `solicitall.php`, `view_solicitud.php`, `search.php` | Listado y búsqueda de solicitudes según el filtro de área/usuario |
| Edición y resolución | `edit_solicitud.php`, `rev_solicitud.php`, `rev_solicitud(Cap).php`, `rev_solicitud(Cap+).php` | Corrección de datos y cambio de estatus/asignación |
| Reportes | `report_global_a.php`, `report_global_b.php`, `report_global_vista.php`, `report_globalfech_user.php`, `report_user_imp_a/b.php`, `report_user_vista*.php`, `report_solicitudfech*.php`, `0-data_intern.php` | Reportes por fecha/usuario/área, algunos como versión de impresión |
| Estadísticas | `stat.php`, `stat-2.php`, `stat2.php` | Paneles de conteo (usan `data_act_1..4()`) |
| Soporte técnico (módulo aparte, mismo prefijo `1-` en 4 archivos sueltos) | `1-control_inv_imp_a/b.php`, `1-report_support.php`, `1-report_support_fech_user.php` | Reportes de impresión de equipos e informe de soporte IT — usan funciones de `5-Equip.php`/`sql.php`, no de `1-SA.php` |

**Tablas relacionadas:** `act_process` (tabla central), `tip_act` (tipo de acta), `tip_det_act` (subtipo/detalle de trámite), `tip_enc` (tipo de encargado/atención), `priority`, `status_sol`, `municipality`, `users`.

**Funciones principales de `includes/1-SA.php`:**

| Función | Descripción |
|---|---|
| `data_act_1..4()` | Conteos agregados para los paneles de estadísticas (`stat*.php`) |
| `join_act_table()` / `join_act_table1..4()` | Variantes de listado de `act_process` filtradas por estatus/área para las distintas bandejas |
| `join_act_capus()`, `join_act_cap2..4()` | Listados filtrados por usuario asignado (vista "Captura") |
| `gene_table_corr($uarea,$solu)`, `gene_table_cap($uarea,$solu)` | Listados genéricos parametrizados por área y estatus, reutilizados por varias páginas |
| `join_act_tablesolic1..4($uarea,$userid)` | Listados filtrados por el usuario que capturó la solicitud (vista "Atención al Usuario") |
| `find_by_idact($table,$id)` | Busca un registro activo por `id` en cualquier tabla tipo `act_process` |

#### Módulo 5 — Equipos (`5-Equip.php`)

Control de inventario de equipos de cómputo y bienes patrimoniales del Registro Civil. La tabla central es `products`, con catálogos de `categories`, `mark` (marca), `model` (modelo) y `status` (condición del equipo). No es un sistema de tickets sino un CRUD de inventario clásico con flujo de alta → asignación → baja.

**Flujo:** alta en `add_product.php` (elige oficialía/lugar vía `place_inf()`, modelo → marca automática vía `model_inf()`, usuario asignado); consulta general en `control_inventory.php` (usa `join_product_table()`/`join_product_table_solicitud()`); edición en `edit_product.php`; búsqueda por número de serie/código en `search_equip*.php`; proceso de baja en `equipdown.php` (lista candidatos, `pro_stat = '5'`) → `equipdown-b.php`/`equipdown-c.php` (bloqueo/confirmación del proceso) → queda reflejado en `control_inv_baja.php`. `control_inv_count.php` agrega estadísticas (duplicados, totales, por usuario, por estatus, por categoría).

**Páginas de operación agrupadas por función:**

| Grupo | Ejemplos | Función |
|---|---|---|
| Alta / edición / detalle | `add_product.php`, `edit_product.php`, `view_product.php`, `product.php` | CRUD de un equipo |
| Listado y filtros | `control_inventory.php`, `filter_product_a.php`, `filter_product_b.php`, `filter_product_b_rep.php` | Vista general con filtros por modelo/categoría/estatus/asignado/lugar/marca |
| Baja de equipo | `equipdown.php`, `equipdown-b.php`, `equipdown-c.php`, `control_inv_baja.php` | Marcar equipo como dado de baja (`pro_stat='5'`/`'10'`) y su listado histórico |
| Búsqueda | `search_equip.php`, `search_equip_ns.php`, `search_equip_code.php` (+ variantes `_js.php` de autocompletado AJAX) | Búsqueda por nombre/serie/código |
| Reportes e impresión | `report_equip.php`, `report_equip_10.php`, `imp_one_equip.php`, `1-control_inv_imp_a/b.php` | Listados imprimibles y de impresiones históricas (`pro_imp_1`/`pro_imp_2`) |
| Estadísticas y control cruzado | `control_inv_count.php`, `control_inv_model.php` (+`_rep`), `control_inv_place.php` (+`_rep`), `control_inv_status.php` (+`_rep`), `control_inv_user.php` (+`_rep`), `control_inv_umod.php`, `control_inv_ip.php` | Conteos y listados agrupados por modelo/lugar/estatus/usuario asignado o modificador/IP asignada |
| Invalidación (integración con otro módulo) | `g-invalidate_data.php`, `g-control_data_local_inv.php`, `Δ-invalidate_doc.php` | Puentes de invalidación de datos con el módulo Δ (oficialías) |

**Tablas relacionadas:** `products` (tabla central: `pro_code`, `pro_ser`, `pro_mod`, `pro_mark`, `pro_stat`, `pro_asign`, `pro_mun`, `pro_ofi`, `pla_sub`, `pro_ip`, `quantity`, `buy_price`, `sale_price`, `bajapro_fech`, `pro_code_int`), `categories`, `mark`, `model`, `status`, `pro_imp_1` / `pro_imp_2` (lotes/hojas de impresión de etiquetas), `places`, `municipality`, `user_carg` (cargo del usuario asignado).

**Funciones principales de `includes/5-Equip.php`:**

| Función | Descripción |
|---|---|
| `join_product_table()` / `join_product_table_solicitud($plaequi)` | Listado general de equipos, o filtrado por lugar/oficialía |
| `find_filter_b(...)` / `count_find_filter_b(...)` | Listado y conteo filtrado por modelo/categoría/estatus/asignado/lugar/marca |
| `join_equipdown_table()` / `join_equipdown_10()` | Equipos marcados para baja (`pro_stat='5'`/`'10'`) |
| `count_equip_total()`, `count_equip_dup()`, `count_equip_usadd()`, `count_equip_usmod()`, `count_equip_stat()`, `count_equip_cat()`, `count_equip_cat_baja()` | Conteos para el panel de `control_inv_count.php` |
| `find_by_imp($pro_imp)` | Detalle de un lote de impresión de etiqueta |
| `users_equip_assign($table)` | Usuarios activos disponibles para asignar un equipo, con su lugar y cargo |
| `find_by_idequip($table,$id)` | Busca un equipo activo por `id` |

#### Módulo 6 — Digitalización (`6-Digi.php`)

Ticketing de solicitudes de digitalización de cajas de archivo físico, sobre la tabla `dig_process` — estructuralmente es un calco del Módulo 1 (mismos campos de prioridad/estatus/asignación) pero orientado a cajas en vez de actas individuales. Sus páginas reales **no** usan prefijo `6-`, sino `digi-*.php` (3 páginas: `digi-add_digitalizacion.php`, `digi-control.php`, `digi-rev.php`).

**Flujo:** se registra una caja a digitalizar en `digi-add_digitalizacion.php` — oficialía de origen, año/tipo de acto/libro, rango de actas contenidas (`ra1_dig`–`ra2_dig`), identificador de caja (`box_dig`) y código de barras, más una nota de hasta 300 caracteres — quedando como fila en `dig_process` con estatus inicial `3` y área asignada `1`. `digi-control.php` es el tablero: separa las cajas en 5 vistas según estatus (abiertas/asignadas `dig_join_table_0`, en captura `dig_join_table_1`, con error/revisar `dig_join_table_2`, resueltas/cerradas `dig_join_table_3`, en proceso `dig_join_table_4`). `digi-rev.php` es la pantalla de revisión/cierre de una caja.

**Tablas relacionadas:** `dig_process` (tabla central: `pla_dig`, `mun_dig`, `ofi_dig`, `year_dig`, `mounth_dig`, `box_dig`, `box_indi`, `ra1_dig`, `ra2_dig`, `rep_dig`, `solu_dig`, `prio_dig`, `us_add`, `us_atend`, `us_assign`, `us_assign_mov`, `are_assign`), `municipality`, `places`, `priority`, `status_sol`, `users`.

**Funciones principales de `includes/6-Digi.php`:**

| Función | Descripción |
|---|---|
| `dig_join_table_0()` | Últimas 20 cajas abiertas/en proceso/editadas (`solu_dig` IN 1,2,3,6) |
| `dig_join_table_1()` | Cajas abiertas o editadas, orden ascendente por prioridad (cola de trabajo) |
| `dig_join_table_2()` | Cajas en estatus de revisión/error |
| `dig_join_table_3()` | Últimas 10 cajas solucionadas/cerradas |
| `dig_join_table_4()` | Cajas en proceso (`solu_dig = 2`) |

#### Módulo 10 — Almacén (`10-Alma.php`)

El módulo de mayor tamaño y complejidad del sistema (~2400 líneas, ~120 funciones en `includes/10-Alma.php`, más de 130 páginas de operación en `RC/10-*.php`). Gestiona todo el flujo de recepción y control de **formatos de actas del Registro Civil** entregados a las oficialías del estado.

**Conceptos de dominio:**

| Concepto | Significado |
|---|---|
| **Oficialía / Lugar** | Unidad operativa del Registro Civil que recibe folios y captura registros (tabla `places`) |
| **Formato** (`select_type`) | Tipo de acta/folio: `1` = Único (Certificada), `2` = Homologado, `3` = Anotaciones Marginales |
| **Remesa** | Lote de folios (rango de números) asignado/entregado a una oficialía (`rc_alm_rem`, `rc_format_delivery`) |
| **`format_key`** | Rangos de folios asignados a un lugar/formato y su estado de aceptación (`process`: `1` aceptada, `0` no aceptada) |
| **`formato_almacen`** | Registro individual de cada folio capturado (fecha, tipo de registro, banco, referencia de depósito, etc.) — la tabla central del módulo |
| **Caja (`rc_alm_box`)** | Unidad física de archivo donde se resguardan los formatos ya procesados |
| **Cierre (`cierre_formato`)** | Corte/cierre mensual de captura por oficialía y formato |

**Flujo general:**

```
Almacén asigna una remesa (rango de folios) a una oficialía
        │
        ▼
Oficialía acepta la remesa (10-accept_format.php) → format_key.process = 1
        │
        ▼
Oficialía registra folios uno por uno (10-add_registry.php),
   por rango (10-add_registry_range.php → 10-bulk_registry_range.php),
   o en lote vía Excel (10-add_registry_bulk_excel.php)
        │
        ▼
Los registros quedan en `formato_almacen`; Administración/Almacén
   controla recepción (10-control_reception_neo.php), consulta y
   corrige (10-doc_ver_admin.php, 10-edit_registry.php), genera
   reportes/formatos PDF y hace el cierre mensual (10-cut_month.php)
```

**Páginas de operación agrupadas por función** (prefijo `RC/10-*.php`):

| Grupo | Ejemplos | Función |
|---|---|---|
| Alta de registros | `add_registry.php`, `add_registry_range.php`, `add_registry_bulk_excel.php`, `add_registry_multiple.php` | Distintas formas de capturar folios (individual, rango, Excel, múltiple); existen variantes históricas (`_original`, `_range2`, `_excel`) conservadas sin estar necesariamente enlazadas |
| Recepción / aceptación de remesas | `accept_format.php`, `add_rem.php`, `cancel_rem.php`, `control_reception*.php` (`-b`, `-c`, `-d`, `_evo`, `_neo`, `_ingresar`, `_ofi`) | Asignación de rangos a oficialías y su aceptación; `_neo` es la variante activa actual |
| Validación de rangos | `check_ran1_01..08.php`, `check_ran2_01..08.php`, `check_ran1/2_delivery_01..08.php` | Endpoints AJAX de validación de disponibilidad de un rango de folios, uno por cada "posición"/slot del formulario de asignación |
| Cajas físicas | `add_box.php`, `control_box.php`, `control_box_delivery.php`, `edit_box.php`, `view_box.php`, `check_availablity_box.php` | Alta y control de cajas de archivo físico |
| Consulta y corrección de documentos | `doc_ver.php`, `doc_ver_admin.php`, `doc_ver_admin_range.php`, `doc_ver_final.php`, `doc_ver_oficialia.php`, `doc_ver_range.php`, `edit_registry.php`, `edit_data.php` | Búsqueda, visualización y corrección de folios ya capturados |
| Cierre mensual | `cut_month.php`, `cut_month_2.php`, `control_cierre.php` | Corte de captura por período |
| Reportes y formatos PDF | `receipt_format*.php`, `ofi_report_format*.php`, `report_delivery*.php`, `view_forms.php`, `view_format_assign.php` | Generación de comprobantes y reportes en PDF |
| Predicción estadística | `control_data_prediction.php`, `predictor_py.php` | Proyección de volumen documental — ver detalle abajo |
| Entregas / bancos | `add_ent.php`, `control_ent*.php`, `edit_bank*.php`, `edit_pay.php`, `entrega_formato*.php` | Entrega física de formatos y control de pagos/depósitos bancarios asociados |
| Administración de tarifas | `tarifario.php`, `preciosMenu.php` | Tarifas por tipo de registro |
| Anotaciones marginales | `add_anot.php`, `ver_todo_marginales.php` | Captura y consulta del `select_type = 3` |

**Predicción estadística:** `10-control_data_prediction.php` llama `predecirSiguienteMes($datos)` para proyectar el volumen de captura del siguiente mes por tipo de formato. `10-predictor_py.php` expone `prediccionPython($data)`, que invoca un script externo `predictor.py` vía `shell_exec()` (con el payload protegido por `escapeshellarg()`) y parsea el JSON de respuesta — es decir, el módulo delega el cálculo de la predicción a un proceso Python separado en vez de calcularlo en PHP.

**Alta masiva de folios vía Excel** (agregada 2026-08, spec: `docs/superpowers/specs/2026-08-18-alta-masiva-folios-excel-design.md`):

- `RC/10-plantilla_registro_excel.php` — genera un `.xlsx` en blanco con la cabecera correcta según Formato (Único/Homologado) y Mes/Año elegidos, usando `PhpOffice\PhpSpreadsheet`.
- `RC/10-add_registry_bulk_excel.php` — sube el Excel lleno y lo procesa en tres pasos, sin usar `$_SESSION` para los datos (van embebidos como JSON en el HTML):
  1. **Validar** (`action=validar`): valida la "firma" de la celda `A1` (`"{Formato} {MM}-{AAAA}"`) y los encabezados de la fila 2 contra lo declarado en el formulario; trae en dos consultas en lote las remesas del lugar/formato y los folios ya existentes; clasifica cada fila en **Vacía**, **Fuera de remesa**, **Remesa no aceptada**, **Fecha inválida**, **Conflicto** (folio ya existe con datos distintos) o **Limpia**.
  2. **Asistente** (JavaScript, sin recargar): recorre una por una solo las filas con problema — el usuario debe reconocer cada caso o, en conflictos, elegir "Conservar actual" / "Usar del Excel" — antes de llegar a la confirmación final. Diseño deliberadamente no-masivo: el usuario pidió que los errores sean "notables" en vez de un resumen donde algo se pase por alto.
  3. **Confirmar y guardar**: envía las filas resultantes en bloques de 10 al endpoint ya existente `RC/10-bulk_registry_range.php?action=bulk_save` (reutilizado sin modificarlo), que ya maneja transacción, detección de duplicados y descuento de `format_key.restantes`.
- Fuera de alcance de esta función: CSV, Anotaciones Marginales (`select_type = 3`), historial de qué usuario subió qué archivo.

**Tablas relacionadas:** `rc_alm_form`, `rc_alm_box`, `rc_alm_rem`, `rc_format_delivery`, `rc_format_delivery_abn`, `rc_format_oficialia`, `rc_format_process`, `rc_format_report`, `rc_log_alm`, `cierre_formato`, `format_key`, `formato_almacen`, `name_doc`, `name_doc_anot`, `name_doc_unic`, `price`, `rc_concept`, `rc_user_data`, `municipality`, `places`.

#### Módulo 11 — Brigadas (`11-Brig.php`)

Registro de brigadas de campo del Registro Civil (roster interno de comisiones y del personal que asiste a cada una), sobre las tablas `brigada` (la comisión/salida en sí) y `brig_asist` (personal asignado a cada brigada). Sus 8 páginas viven en `RC/11-*.php`.

**Flujo:** se da de alta una brigada en `11-edit_brig.php` (fecha, municipio, descripción, institución convocante vía catálogo `institucion`); se le asignan usuarios asistentes en `11-add_usassistbrig.php` (valida que el mismo usuario no quede duplicado en la misma brigada con `filt_brig_info_asist()`); `11-control_brigadas.php` es el tablero principal (filtrado por año vía `?RC=`), con vistas separadas de brigadas activas y su histórico (`brig_hist = '1'`); `11-view_brig.php` / `11-view_brigasist.php` muestran el detalle de una brigada y su personal asistente; `11-delete_brig.php` hace baja lógica (`active='0'`) tanto de la brigada como de sus asistentes, dejando registro en `log_db` vía `log_brigdel()`. `11-edit_brig(historico).php` y `11-add_fichcapt(fin).php` son variantes/flujos descontinuados (la propia UI de `add_solitip.php` los marca "Descontinuado").

**Distinción con `♤-Brig.php` ("brigadas especiales"):** es un módulo separado, con su propio prefijo de páginas `♤-*.php` y tablas propias (`11_brig`, `11_brig_ans`, `11_brig_comment`) que **no** se relacionan con `brigada`/`brig_asist` — ver detalle en la sección de módulos con símbolos especiales, más abajo. En síntesis: `11-Brig.php` administra el **roster interno** de brigadas y su personal; `♤-Brig.php` administra la **bandeja de solicitudes/aprobación** de comisiones especiales solicitadas por terceros.

**Tablas relacionadas:** `brigada` (tabla central: `brig_descrip`, `brig_dat`, `brig_mun`, `brig_hist`, `brig_active`), `brig_asist` (`brigada` FK, `us_asist`, `brig_dat`, `brig_mun`), `institucion`, `municipality`, `users`, `log_db`.

**Funciones principales de `includes/11-Brig.php`:**

| Función | Descripción |
|---|---|
| `join_brig_info()` | Últimas 10 brigadas activas |
| `join_brig_infohist()` | Brigadas históricas (`brig_hist='1'`), hasta 15 |
| `join_brigasist_info($brigada)` | Personal asistente de una brigada (hasta 15, más recientes primero) |
| `join_brig_info_asist($brigada)` | Detalle de una brigada específica por `id` |
| `filt_brig_info_asist($user,$brigada)` | Verifica si un usuario ya está asignado a esa brigada (evita duplicados) |
| `find_allusactbrig($table)` | Usuarios activos habilitados para brigada (`brig_active='1'`) |
| `delete_by_id($table,$id)` / `delete_by_brigasist($table,$id)` | Baja lógica (`active='0'`) de una brigada o de sus asistentes |
| `log_brigdel(...)` | Registra en `log_db` la eliminación de una brigada |
| `find_by_brigaid($table,$id)` | Busca un registro de brigada activo por `id` |

#### Módulo 12 — Suministros (`includes/12-Sum.php`)

Control de insumos de oficina: catálogo de productos, pedidos de compra, recepción, stock, distribución a lugares, y requisiciones que los lugares levantan hacia Administración. Sus páginas de operación viven directamente en `RC/12-*.php`.

**Documentación completa:** [§6](#6-módulo-12--suministros-detalle-técnico)

#### Módulo 32 — Inhumaciones (`32-mod-10.php`)

> **Precisión respecto a versiones previas:** el módulo no captura la acta de defunción original (con declarante y testigos) — eso ocurre en otro módulo del sistema. `32-mod-10.php` administra las **órdenes de inhumación/cremación**: el trámite administrativo que autoriza el entierro o cremación de una persona ya fallecida, referenciando el número de certificado/folio de una acta de defunción existente, más un "libro interno" separado para indexar y localizar esas actas por foja/libro. Es el módulo numerado más grande: ~940 líneas en el include y 44 páginas `RC/32-*.php`.

**Conceptos de dominio:**

| Concepto | Significado |
|---|---|
| **Orden de inhumación** (`32_pro_ord_inu`) | Trámite central: datos del suscrito (quien solicita, normalmente un familiar), del difunto, parentesco, funeraria, y destino final (Panteón o Crematorio) |
| **`pro_type_procedure`** (`tip_select`, 1–6) | Tipo de trámite: `1` fallecimiento con opción de muerte fetal, `2`/`3` difunto identificado o miembro corporal (restos/amputación), `5` defunción ocurrida en otro estado de México, `6` defunción internacional |
| **Turno (`pro_turn`/`pro_section`)** | Folio de atención autogenerado (`auto_turn()`), tipo "ficha de fila" — sección `H` para órdenes normales, `D` para registros del libro interno |
| **Libro interno** (`32_pro_ord_inu_2`) | Índice separado de actas ya asentadas (Foja, No. Acta, Sexo, Estado Civil, código), usado para búsqueda/cruce, no para emitir la orden en sí |
| **`32_pro_ord_inu_mod`** | Bitácora espejo: cada edición de una orden inserta una copia "antes" de los ~38 campos relevantes, para auditoría de cambios |
| **Funeraria / destino** | `pro_mortuary` (nombre de funeraria), `pro_tip_mortuary` (Panteón=1/Crematorio=2), `pro_name_pantheon` (nombre del panteón/crematorio); catálogo de funerarias en `32_services_health`/`32_type_mortuary` |

**Flujo general:**

```
Familiar/suscrito solicita orden de inhumación o cremación
        │
        ▼
Captura en 32-add_data_def.php (vía 32-add_data_menu.php / 32-main-add_data_menu.php):
  datos del suscrito, del difunto, parentesco, No. de certificado
  de defunción ya emitido, funeraria y destino final
  → INSERT en 32_pro_ord_inu, con turno autogenerado (auto_turn())
        │
        ▼
Tablero 32-control_data_inhumation.php (y variante _supervisor):
  separa por estatus (abiertas/editadas vs. solucionadas/cerradas),
  conteos por día y por mes
        │
        ▼
Revisión/edición: 32-rev_data_def.php, 32-edit_data_def.php,
  32-edit_rev_data_def.php  → cada edición se espeja en
  32_pro_ord_inu_mod (bitácora) vía log_mirrow_32()
        │
        ▼
Emisión de boleta: 32-print_receipt.php / 32-print_receipt_new.php
  (HTML imprimible vía @media print, NO usa dompdf)
```

En paralelo, el **libro interno** (`32-add_intern_inu.php`, `32-control_intern_inu.php` y variantes `_all`/`_sub`) captura/indexa actas ya asentadas (Foja, No. Acta, Sexo, Estado Civil) sobre `32_pro_ord_inu_2`, independiente del flujo de órdenes, para permitir búsquedas cruzadas (`32-search_application_a/b.php`, `32-s_intern_inu.php`).

**Páginas de operación agrupadas por función** (44 páginas `RC/32-*.php`):

| Grupo | Ejemplos | Función |
|---|---|---|
| Órdenes de inhumación/cremación | `add_data_def.php`, `add_data_menu.php`, `main-add_data_menu.php`, `main-add_data_def.php`, `edit_data_def.php`, `rev_data_def.php`, `rev_data_def_edit.php`, `edit_rev_data_def.php`, `view_data_def.php` | Alta, edición y revisión de una orden individual |
| Tableros de control | `control_data_inhumation.php`, `control_data_inhumation_supervisor.php` | Bandeja principal por estatus, con conteos diarios/mensuales |
| Libro interno (índice de actas) | `add_intern_inu.php`, `add_intern_menu.php`, `edit_intern_inu.php`, `view_intern_inu.php`, `control_intern_inu.php`, `control_intern_inu_all.php`, `control_sub_intern_inu.php`, `rev_inter_inu.php`, `rev_sub_inter_inu.php`, `s_intern_inu.php` | Captura y consulta del índice de actas por foja/libro, separado de las órdenes |
| Búsqueda | `search_application_a.php`, `search_application_b.php` | Localización de una orden o registro del libro |
| Impresión de boleta | `print_menu.php`, `print_receipt.php`, `print_receipt_new.php`, `main-print_receipt.php` | Emisión de la boleta/comprobante en HTML imprimible |
| Reportes | `report_inhu.php`, `report_intern_inu.php`, `report_sub_intern_inu.php`, `report_intern_imp_a.php`, `report_sub_intern_imp_a.php`, `report_user_imp_a.php`, `report_user_imp_b.php`, `report_user_vista_a.php`, `report_user_vista_b.php` | Reportes por fecha/usuario, con variantes de impresión |
| Bitácora de ediciones | `data_log_mod.php`, `data_log_mod_a.php`, `data_log_mod_b.php`, `view_data_log_mod.php` | Consulta del espejo de cambios (`32_pro_ord_inu_mod`) |
| Turnos y fecha | `toma_turn.php`, `date.php`, `table.php` | Pantalla de ficha/turno de atención |
| Catálogo de servicios funerarios | `services.php` | Listado de funerarias por tipo (`32_services_health`/`32_type_mortuary`) |

**Tablas relacionadas:** `32_pro_ord_inu` (órdenes, tabla central), `32_pro_ord_inu_2` (libro interno/índice de actas), `32_pro_ord_inu_mod` (bitácora espejo de ediciones), `32_log_edit`, `32_help_estado` (estados capturados libremente para defunciones internacionales), `32_pro_relationship` (catálogo de parentesco), `32_services_health` / `32_type_mortuary` (catálogo de funerarias), `status_sol`, `priority`, `tip_act`, `tip_det_act`, `tip_enc`, `municipality`, `state`, `state_municipality`, `country`, `p_archive`, `users`.

**Funciones principales de `includes/32-mod-10.php`:**

| Sección | Funciones |
|---|---|
| Listados de bandeja | `join_32_table_o()` (abiertas/editadas, últimas 20), `join_32_table_c()` (solucionadas, últimas 10) |
| Detalle para impresión de boleta | `join_32_table_o_print`, `join_32_table_o2_print` (defunción en otro estado), `join_32_table_o3_print` (defunción internacional) |
| Detalle para edición | `join_32_table_o_edit`, `join_32_table_o2_edit`, `join_32_table_end_edit`, `join_32_table_view`, `join_32_table_view2` |
| Bitácora | `log_register_32($table,$id)`, `log_mirrow_32(...)` (39 parámetros, un `INSERT` espejo completo por edición), `view_log_edit_32(...)` |
| Conteos globales | `count_inhu_global($solu)`, `count_per_day_add/pending_fol/aggregate_fol`, `count_per_month_add/pending_fol/aggregate_fol` |
| Conteos para reportes por rango de fecha | Familia `count_by_type_0..3` (y sus variantes `_1`/`_2`/`_3` y `_end`) — desglose por tipo de trámite y por usuario que capturó/atendió, acotado por fecha |
| Búsqueda | `find_ord_by_cert($sol_name)`, `find_all_ord_info_by_cert($code)`, `find_32_filter_b(...)` |
| Turno y gráficas | `auto_turn()` (siguiente número de ficha), `grafic_def_1/2(...)` (series para gráficas de defunciones) |

> **Nota:** `find_capbookactive($table)`, mencionada como función auxiliar del módulo en versiones previas de este documento, en realidad está definida en `includes/sql.php`, no en `32-mod-10.php`.

#### Módulos con Letras Griegas — introducción

Diez módulos usan una letra griega como prefijo de archivo. La mayoría (excepto Γ, Ξ, Ω) implementan el mismo patrón de **"solicitud de documentos por área"**: un usuario da de alta un documento/solicitud, se turna o asigna a otra área/usuario, esa área responde o resuelve, y queda historial de vistas y bitácora. Investigar el código confirmó que **el módulo Δ (Delta) es la plantilla original** de la que se copiaron los demás — su archivo de include conserva el comentario de cabecera más completo, y varios módulos posteriores (Θ, Λ, Ω, ø) arrastran funciones o consultas que todavía apuntan a tablas de Δ o de otro módulo hermano, residuo de copiar-pegar sin terminar de adaptar. Cada módulo sigue la misma estructura de archivos:

- `RC/includes/{símbolo}-unknown.php` — funciones de negocio del módulo (solo una parte suele ser código realmente usado; el resto son variantes históricas o restos de la plantilla original)
- `RC/includes/{símbolo}-upload.php` o `{símbolo}-upload-doc.php` — clase de subida de archivos para ese módulo
- `RC/{símbolo}-*.php` — páginas de operación

**Solo dos de los diez están confirmados como enlazados en el menú principal activo** (`RC/layouts/menu.php`): **Γ** ("Compartido") y **Π** ("Jurídico"). El resto se sirve, si acaso, a través del sistema de menú dinámico por departamento almacenado en base de datos (tabla `0_table_menu`, resuelto por `menu_view_1()`/`menu_view_2()` en tiempo de ejecución) — no se pudo confirmar desde el código estático cuáles de ellos están realmente visibles para algún departamento hoy. Varios (Θ, Λ, Ξ, Ω) tienen su control de acceso por área comentado/deshabilitado en el código, por lo que actualmente cualquier usuario con el nivel de sesión requerido puede entrar si conoce la URL.

**Convención real de clases de upload** (corrige la lista genérica de versiones previas de este documento):

| Símbolo | Clase | Archivo |
|---|---|---|
| Δ | `Docs` | `Δ-upload-doc.php` |
| Θ | `doc_Θ` | `Θ-upload.php` |
| Λ | `doc_Λ` | `Λ-upload.php` |
| Ψ | `doc_Ψ` | `Ψ-upload.php` |
| Γ | `DocsΓ` | `Γ-upload-doc.php` |
| Π | `Docs_Π` | `Π-upload-doc.php` |
| Ξ | `Model_Ξ` | `Ξ-upload-mod.php` |
| Ω | `Arch` | `Ω-upload.php` (cargada pero comentada en `load.php`/`loadOLD.php`/`firstload.php` — clase no activa) |
| Σ | `DocsΣ` | `Σ-upload-doc.php` |
| ø | `DocsUp` | `ø-upload-doc.php` (**no se incluye desde `load.php`** — código muerto, ver detalle en el módulo ø) |

---

#### Módulo Δ (Delta) — Subsidios del Registro Civil (Dirección General del Registro Civil, NL)

Es el módulo más grande del sistema (55 páginas `RC/Δ-*.php`, ~27 KB el include activo, ~31 KB la clase de subida). Gestiona solicitudes de **subsidio** (exención/reducción de costos de trámites del Registro Civil, incluyendo una categoría histórica "SARS-CoV-2 (COVID-19)") presentadas por particulares o por dependencias, que se turnan secuencialmente entre **Jurídico → Atención al Usuario → Coordinación de Oficialías** hasta su resolución, generación de oficio en PDF y archivo. Es la plantilla de la que se copiaron los demás módulos griegos (alta → asignación/turno → respuesta → vista con historial/log de vistas → permisos).

El módulo está muy vivo: varios archivos activos tienen fecha de modificación de enero de 2026 (`Δ-add_doc.php`, `Δ-edit_doc.php`, `Δ-reply_doc.php`, `Δ-view_reply_doc.php`, `Δ-delete_doc.php`, `Δ-delete_sub_doc.php`, `Δ-rev_sub_data.php`, `Δ-rev_sub_doc_data.php`), pero arrastra una enorme cantidad de variantes duplicadas/experimentales (`copy`, `OLD`, `SQL`, `OG`, `Past`, `Original`, `FZ`, `1`, `2`) coexistiendo en el mismo directorio con los archivos realmente enlazados.

**Archivos activos vs históricos:**

| Archivo | Estado | Notas |
|---|---|---|
| `includes/Δ-unknown.php` | Activo (cargado por `load.php`) | Funciones de negocio; su comentario de cabecera está desactualizado — falta `d_ofi_type` (muy usada), `d_cont_pdf`/`d_sub_cont_pdf` (agregadas 28/08/2025) |
| `includes/Δ-unknown Original.php`, `Δ-unknown1.php` | Muerto | No referenciados en `load.php` |
| `includes/Δ-upload-doc.php` | Activo (cargado por `load.php`) | Clase `Docs`, subida/edición de archivos PDF |
| `includes/Δ-upload-docSQL.php` | Muerto | No referenciado en `load.php` |
| `RC/Δ/` (subcarpeta, 33 archivos) | Muerto en bloque | Copia de respaldo completa del módulo (mayormente 2023), sin ruta web activa ni includes |

**Conceptos y tablas:**

| Tabla | Uso |
|---|---|
| `D_cont_doc` / `d_cont_doc` | Tabla principal de solicitudes (mayúscula/minúscula inconsistente en el código) |
| `d_sub_cont_doc` | Movimientos/respuestas secundarias (turnos entre áreas) |
| `d_ofi_type` | Catálogo de números de oficio (`ofi_num`, `ofi_name`, `ofi_status`) |
| `d_type_concept` | Catálogo de conceptos de subsidio |
| `d_type_doc` | Catálogo de tipos de documento |
| `d_dependencies` | Catálogo de dependencias solicitantes |
| `d_log_view` | Log de vistas/consultas del documento |
| `d_cont_pdf` / `d_sub_cont_pdf` | IDs de PDF generado |
| `users`, `user_area`, `user_carg`, `status_sol` | Catálogos transversales del sistema |

Estados típicos de `doc_sol`: `1` ingresado, `2` en proceso/turnado, `4` respondido, `5`/`6` editado/cerrado.

**Páginas agrupadas por función:**

| Función | Activas (enlazadas) | Duplicadas/históricas |
|---|---|---|
| Alta | `Δ-add_doc.php` (multi-tipo: particular/dependencia/COVID-19), `Δ-add_doc-b.php` (segunda etapa), `Δ-add_ofi.php` (alta de número de oficio) | `Δ-add_doc copy.php`, `Δ-add_docOLD.php`, `Δ-add_docSQL.php`; huérfana `Δ-add_doc_validate.php` |
| Edición | `Δ-edit_doc.php` (113 KB), `Δ-edit_group.php` | `Δ-edit_redaccion.php`/`OLD` (huérfanas); `Δ-edit_sub_doc_data.php` (solo existe en `RC/Δ/`) |
| Control/listado | `Δ-control_data_requests.php` ("Control de Oficios"), `Δ-control_sub_data_requests.php` ("Solicitudes"), `Δ-group.php` (catálogo de oficios) | `Δ-control_data_requests Original.php`, `...FZ.php` |
| Ver/detalle | `Δ-view_data.php`, `Δ-view_doc.php`, `Δ-view_reply_doc.php` (59 KB, "Revisión") | `Δ-view_docMain.php` (huérfana), `Δ-view_reply_docOG.php` |
| Responder | `Δ-reply_doc.php` (86 KB), `Δ-reply_doc_end.php`, `Δ-reply_pending_doc.php`, `Δ-reply_finalized_doc.php` | `Δ-reply_doc1.php`, `OG`, `Past`; `Δ-reply_all.php` conserva el título fantasma "Lista de Equipos por Ubicación" (plantilla copiada sin renombrar) |
| Revisión/turno secundario | `Δ-rev_sub_data.php`, `Δ-rev_sub_doc_data.php`, `Δ-rev_sub_doc_data_upload.php`, `Δ-reply_sub_pending_doc.php`, `Δ-reply_sub_doc.php` | `cSQL.php`, `1.php`; `Δ-rev_data.php` sin enlaces entrantes detectados |
| Búsqueda | `Δ-search_doc.php` + `_js.php`, `Δ-search_sub_doc.php` + `_js.php` | — |
| Eliminar/invalidar | `Δ-delete_doc.php`, `Δ-delete_sub_doc.php`, `Δ-invalidate_doc.php` | — |
| Validación de trámite secundario | `Δ-sub_doc.php`, `Δ-sub_doc_validate.php` | `2.php`, `1.php`, `OLD.php` |
| Generación de PDF/oficio | `Δ-generate_pdf_1.php`, `Δ-generate_pdf_2.php` | `Δ-format_maker.php`, `Δ-helperFile1.php`, `Δ-sub_helperView2.php` — sin referencias entrantes detectadas |

**Funciones principales de `includes/Δ-unknown.php`:**

| Función | Descripción |
|---|---|
| `table_all_Δ()` / `table_all_sub_Δ()` | Listado principal/secundario de solicitudes por estado y tipo |
| `join_Δ_table_o_edit()` / `join_Δ_table_o_view()` | JOIN completo para edición y vista de una solicitud individual |
| `join_Δ_table_reply_1/sub_1/2()` | Historial de respuestas/turnos de un documento |
| `join_Δ_table_log_View()` / `insert_log_Δ()` / `update_log_Δ()` | Log de vistas por usuario/área |
| `update_process()` / `update_process_on()` | Cambia `doc_sol` a "en proceso" y asigna `us_attend` |
| `update_docs_Δ_a_1/2()` / `update_docs_Δ_of_1/2()` | Actualización masiva de campos al editar (tipo particular u oficio) |
| `insert_data_Δ()` / `insert_invalidate()` | Inserta movimiento de turno / marca de invalidación |
| `find_data_Δ()` / `find_all_data_Δ()` / `find_doc_by_control()` | Búsqueda por folio interno |
| `auto_turn_Δ()` | Calcula el siguiente número de turno/folio del año |
| `Δ_get_active_ofi()` / `Δ_getby_id()` / `find_ofi_info_Δ()` | Catálogo de números de oficio (`d_ofi_type`) |
| `Δ_latest_pdf()` / `Δ_latest_doc()` / `latest_sub_pdf()` | Obtienen el último ID insertado para enlazar el PDF generado |

**Funciones principales de `includes/Δ-upload-doc.php`** (clase `Docs`):

| Método | Descripción |
|---|---|
| `file_ext()` | Valida que el archivo subido sea PDF |
| `upload_docs_Δ_a()` / `process_a()` / `insert_docs_a()` | Sube e inserta el documento inicial de la solicitud |
| `edit_process_a()` | Reemplaza el archivo adjunto al editar una solicitud existente |
| `process_b()` / `insert_docs_b()` | Sube el segundo archivo asociado (respuesta u oficio) |
| `process_c()` / `insert_docs_c()` | Sube un tercer tipo de archivo complementario |
| `media_destroydocs_a/b/c()` | Elimina el archivo físico del disco al reemplazar o invalidar |
| `edit_process_i_act()` | Edición del archivo "i" (inicial) sobre un registro activo |

---

#### Módulo Θ (Theta) — gestión documental interna (Informática y Oficialía de Partes) — vista "de área"

No existe ningún `<h1>`, `<title>` ni breadcrumb en las 14 páginas que declare el nombre del área. El nombre real se infiere del propio código de control de acceso en `Θ-a-data.php`:

```php
if($area === '1' || $area == '23'){echo'';} //Informatica y Oficialia de Partes
else { $session->msg('d','No tiene permiso para esta ventana.'); redirect('home',false); }
```

Θ es una herramienta de gestión documental interna limitada a **Informática (área `1`)** y **Oficialía de Partes (área `23`)**, solo Admin/Encargado — no un "departamento que solicita documentos a otro" genérico.

**Archivos:** solo existe una versión activa — `includes/Θ-unknown.php` (~13 KB, 41 funciones) e `includes/Θ-upload.php` (clase `doc_Θ`, ~13 KB). Sin variantes históricas dentro de `includes/`.

**Tablas propias:** `z_cont_doc` (documento principal), `z_sub_cont_doc` (respuestas/turnos), `z_log_view` (bitácora de vistas). El prefijo `z_` no corresponde a "Theta" — vestigio de nomenclatura previa a la sustitución por símbolos griegos.

**Acoplamiento confirmado con Δ (real, no código muerto):** `join_Θ_table_o_edit()` y `join_Θ_table_o_view()` hacen `LEFT JOIN d_type_concept`/`d_dependencies` (tablas de Δ) y **sí se invocan activamente** desde `Θ-a-data.php`/`Θ-a-sub-data.php` — Θ depende en tiempo real del esquema de catálogos de Δ. En cambio, `find_z_type_concept()` y `find_t_doc_Θ()` sí son código muerto (sin llamadores, o solo referenciadas en HTML comentado).

**Bug de copiado incompleto:** `Θ-search_sub_doc.php` tiene sus dos `<form>` apuntando a páginas de **Δ**, no de Θ (`action="Δ-search_sub_doc_js.php"` / `action="Δ-search_sub_doc"`) — la búsqueda de sub-documentos de Θ, si se usara, ejecutaría/mostraría resultados del módulo Δ.

**Páginas agrupadas por función (14, sin duplicados/históricos):**

| Grupo | Páginas | Función |
|---|---|---|
| Datos compartidos | `Θ-a-data.php`, `Θ-a-sub-data.php` | Cargan sesión, turno, permisos y resultados antes de renderizar |
| Alta | `Θ-add_doc.php` | Alta de una nueva solicitud/documento |
| Listado/control | `Θ-control_data_requests.php`, `Θ-control_sub_data_requests.php` | Bandeja de solicitudes / bandeja de turnados al área propia |
| Ver/detalle | `Θ-view_reply_doc.php` | Vista de solicitud + respuestas + log de vistas |
| Responder/avanzar | `Θ-reply_doc.php`, `Θ-rev_sub_data.php` | Atender solicitud, insertar respuesta, registrar vista |
| Edición | `Θ-edit_doc.php` | Edición de datos del documento |
| Eliminar | `Θ-delete_doc.php` | Soft-delete, solo si `doc_sol` en `(1,6)` |
| Búsqueda | `Θ-search_doc.php` + `_js.php` (funcional), `Θ-search_sub_doc.php` (roto, ver arriba) + `_js.php` (inalcanzable desde la UI) | Búsqueda principal y de sub-documentos |

**Catálogo de estados `doc_sol`** (deducido de `Θ-search_doc_js.php`, aplica igual a Λ): `1` Pendiente de Liberar · `2` Pendiente · `3` Error · `4` Finalizado · `5` N/A · `6` Editado y Pendiente de Liberar.

**Funciones principales de `includes/Θ-unknown.php`** (selección, 41 en total): `find_user_Θ`/`find_position_Θ`/`find_area_Θ` (catálogos globales); `find_t_doc_Θ`/`find_concept_Θ` (dependen de Δ, la primera muerta); `join_docs_table_recent_Θ` (últimos 10 documentos); `table_all_Θ`/`table_all_sub_Θ` (listados por estado); `join_Θ_table_o_edit`/`_o_view` (punto real de acoplamiento con Δ); `join_Θ_table_reply_*` (respuestas/turnos); `join_Θ_sum_views/reply/docs` (contadores); `insert_log_Θ`/`update_log_Θ` (bitácora de vistas, "una vista por día"); `insert_data_Θ` (turno/respuesta); `update_docs_Θ_a_1/2`/`_of_1/2` (actualización de documento, dos tipos); `auto_turn_Θ()`; `update_process_Θ()` (pasa `doc_sol` de `1` a `2`); `find_doc_by_control_Θ` (búsqueda por folio, sin filtrar por usuario — cualquiera del área ve todo).

`includes/Θ-upload.php` (clase `doc_Θ`, ~30 métodos): sube/valida PDF (máx. 150 MB) en tres capas — A (documento inicial), B (respuesta final, `doc_sol='4'`) y C (contestación) — misma estructura que Δ y Λ.

---

#### Módulo Λ (Lambda) — mismo dominio que Θ; variante "por usuario"

Misma área que Θ (control de acceso textualmente idéntico: `Informatica y Oficialia de Partes`, áreas `1`/`23`) — no es un departamento distinto, es una segunda copia del mismo mini-módulo.

**Archivos:** `includes/Λ-unknown.php` (~13 KB, 41 funciones) e `includes/Λ-upload.php` (clase `doc_Λ`, ~13 KB) — sin variantes históricas.

**Tablas propias:** `l_cont_doc`, `l_sub_cont_doc`, `l_log_view` — mismo esquema que Θ, prefijo `l_` (aquí sí coherente con "Lambda").

**Mismo acoplamiento real con Δ que Θ:** `join_Λ_table_o_edit()`/`_o_view()` (activamente llamadas) hacen `LEFT JOIN d_type_concept`/`d_dependencies`. `find_l_type_concept()` es código muerto, igual que su gemela de Θ.

**Bug de copiado, variante más grave:** Λ **no tiene** `Λ-search_sub_doc.php`. Solo existe el endpoint AJAX `Λ-search_sub_doc_js.php`, referenciado por `libs/js/Λ-functions.js`, pero ninguna página de Λ lo invoca — la búsqueda de sub-documentos de Λ es JS huérfano, inalcanzable desde la interfaz.

**Diferencias funcionales reales con Θ (no solo de nombre):**

| Diferencia | Θ | Λ |
|---|---|---|
| Alcance de `table_all_*()` | Sin filtrar por usuario — ve las solicitudes de **toda el área** | Agrega `us_add = $usfix` — cada usuario ve **solo sus propias** solicitudes |
| `find_doc_by_control_*` | Sin filtro de usuario | Filtra `WHERE us_add=` — búsqueda acotada al propio usuario |
| `update_process_*()` (acción "liberar") | `doc_sol` pasa de `1` a `2` ("Pendiente") | `doc_sol` pasa de `1` a `4` ("Finalizado") directamente |

Esta última diferencia deja una rama de código aparentemente muerta en `Λ-reply_doc.php` (`else if($results['doc_sol'] == 2)`), heredada de la plantilla, porque `update_process_Λ()` nunca deja el documento en estado `2` por ese camino.

**Páginas agrupadas por función (13):** mismos grupos que Θ (datos compartidos, alta, listado/control, ver/detalle, responder/avanzar, edición, eliminar, búsqueda), salvo que falta `Λ-search_sub_doc.php` (ver arriba). `Λ-search_doc.php` + `_js.php` sí es funcional y autocontenido.

**Funciones principales:** mismo catálogo que Θ función por función (sufijo `_Λ` en vez de `_Θ`, mismas firmas) salvo las diferencias de alcance ya señaladas. `includes/Λ-upload.php` (clase `doc_Λ`): mismas 3 capas A/B/C que `doc_Θ`, mismo límite de 150 MB.

**Nota adicional:** `includes/Ψ-upload.php` también contiene funciones (`insert_docs_b`, `media_destroydocs_b`, y la capa C) que escriben sobre `z_cont_doc` — la tabla de Θ, no la de Ψ — sin llamadores detectados en `RC/Ψ-*.php`; parece ser el mismo tipo de residuo de copiado, documentado con más detalle en el módulo Ψ.

---

#### Módulo Ψ (Psi) — Archivo (Solicitud de Documentos y Duplicidad)

El módulo con más páginas de operación del sistema (59 páginas `RC/Ψ-*.php`, ~16 KB en `includes/Ψ-unknown.php`, ~35 KB en `includes/Ψ-upload.php`). Gestiona las solicitudes de documentos custodiados por el departamento **Archivo** (`user_dept = '13'`), formuladas principalmente por Oficialía de Partes y otras áreas, y su eventual escalamiento a Informática/Sistemas (`user_dept = '1'`) para trámites de **duplicidad**.

El nombre real del área se determinó por evidencia directa: comentarios (`//13: Archivo`, `//1: ... Departamento Sistemas y Archivo`), títulos de página (`'Solicitud a Archivo'`, `'Busqueda de Archivo'`, `<h1>Solicitud Archivo Duplicidad</h1>`) y una asignación explícita `$d_assi = encri_d_form("13")` en el alta de solicitudes. El prefijo de tabla `p_` no corresponde a ninguna palabra española que empiece con "P" — probablemente un resabio de nomenclatura sin relación con el nombre real del área.

**Dos sub-flujos conviven bajo el mismo prefijo `Ψ-`:**

| Sub-flujo | Tabla | Quién solicita |
|---|---|---|
| Solicitud de Archivo (documento/acta física) | `p_archive` | Oficialía de Partes (depto 4) y áreas 24/25/21 hacia Archivo (13) |
| Solicitud de Duplicidad a Archivo | `p_usupport` (+ bitácora `p_usupport_rep`) | Archivo (13) hacia Informática/Sistemas (1) cuando se requiere verificar duplicidad |

**Archivos activos vs. históricos/duplicados:** `Ψ-search_application_a/b - copia.php` son copias de respaldo de las páginas de búsqueda; `Ψ-send_request_to_inf copy.php` es copia histórica del envío a Informática; `Ψ-receipt_print_arch.php` y `Ψ-receipt_print_arch_dup.php` son variantes casi idénticas del mismo comprobante; `Ψ-a-data.php` no es página independiente, es un include compartido de control de permisos por área + variables de sesión.

**Conceptos de dominio:**

| Concepto | Significado |
|---|---|
| `p_archive` | Solicitudes de documentos/actas físicas; `a_solu_req` (estado), `us_are`, `us_assign`, `mun_act`, `tip_act`, etc. |
| `p_usupport` | Solicitudes de duplicidad; `solu_act` (estado general), `solu_dept` (estado a nivel Archivo), `solu_dept_2` (estado tras escalar a Informática) |
| `p_usupport_rep` | Bitácora de mensajes/movimientos de una solicitud de duplicidad |
| `dep_assign` | Departamento cifrado al que está turnada la solicitud (`13` Archivo, `1` Informática/Sistemas) |
| `data_id_int` / `data_turn` | Folio automático (`auto_turn_Ψ()`; prefijo `DUP/turno/mes/año` en duplicidad) |
| Documentos I / A / B / I-Act | Slots de archivo adjunto por solicitud, cada uno con su propio campo `file_name_X`/`file_dir_X`/`file_type_X` |

**Flujo — Solicitud de Archivo:**

```
Oficialía de Partes / área solicitante crea la solicitud
   (Ψ-add_request(D/M/N/R/DIV/ADO).php — un formulario casi idéntico
    por tipo de acto, o Ψ-data_application.php)
        │
        ▼
Bandeja (Ψ-requests.php, Ψ-request_arch.php, Ψ-request_au.php)
        │
        ▼
Archivo revisa (Ψ-rev_request.php/_arch/_au, Ψ-edit_request_au.php)
   y adjunta el documento (Ψ-doc_attached_act.php / _arch.php)
        │
        ▼
Cierre (Ψ-end_request_arch.php) o cancelación (Ψ-cancel_request*.php)
        │
        ▼
Comprobante/reporte (Ψ-receipt_print_arch*.php, Ψ-report_movement*.php)
```

**Flujo — Solicitud de Duplicidad:**

```
Archivo genera la solicitud (Ψ-add_request_gen.php → folio "DUP/turno/mes/año")
        │
        ▼
Bandeja (Ψ-requests.php) — si requiere validación técnica, se escala
        │
        ▼
Ψ-send_request_to_inf.php envía a Informática/Sistemas (dep_assign='1')
        │
        ▼
Informática asigna a un operador aleatorio (Ψ-assign_inf.php),
   revisa (Ψ-rev_request_inf.php), adjunta documento (Ψ-doc_attached_inf.php)
        │
        ▼
Cierre (Ψ-end_request_inf.php) o cancelación (Ψ-cancel_request_inf.php)
```

**Páginas de operación agrupadas por función (59 páginas):**

| Grupo | # | Función |
|---|---|---|
| Alta de solicitudes | 10 | Los seis `add_request(X).php` (Defunción/Matrimonio/Nacimiento/Reconocimiento/Divorcio/Adopción) insertan en `p_archive`; `add_request_gen` inserta en `p_usupport` generando folio de duplicidad |
| Bandejas / listado principal | 6 | Tableros de solicitudes abiertas/pendientes/resueltas por sub-flujo y rol |
| Ver / detalle | 3 | Vistas de solo lectura con detalle completo e historial de estado |
| Atender / responder / revisar | 8 | Cambio de estatus, asignación de operador, envío a Informática, edición |
| Finalizar / cerrar | 2 | Marca la solicitud como resuelta, exige documento adjunto |
| Cancelar | 5 | Cancelación en cualquiera de los sub-flujos |
| Adjuntar / ver documento | 8 | Subida (clase `doc_Ψ`) y visualización de PDF por slot (I, A, B, I-Act) |
| Búsqueda | 4 | Búsqueda de solicitudes por nombre/apellidos del solicitante |
| Alertas | 2 | Contador de solicitudes abiertas sin atender, por área |
| Reportes / impresión | 10 | Reportes de movimientos por rango de fecha/operador y comprobantes PDF |
| Include compartido | 1 | `Ψ-a-data.php` — valida permisos por área y expone variables de sesión |

**Tablas de BD reales:** `p_archive`, `p_usupport`, `p_usupport_rep`, `municipality`, `users`, `tip_act`, `tip_enc`, `tip_det_act`, `priority`, `status_sol`; y como código muerto, `z_cont_doc` (tabla de Θ) referenciada en `Ψ-upload.php` sin llamadores en `RC/Ψ-*.php`.

**Funciones principales de `includes/Ψ-unknown.php`** (~30 funciones; más reutilizadas): `auto_turn_Ψ()`; `Ψ_find_by_id`/`_by_sub_id`/`_by_sub_id_2` (búsquedas genéricas); `Ψ_join_table`/`_1/_2/_3` (listados con múltiples `LEFT JOIN` sobre `p_archive`); `Ψ_p_table_all/_open/_pending/_solved` (listados de `p_usupport` por estado); `Ψ_p_table_*_sub*` (mismos listados a nivel departamento, incluyendo escalamiento a Informática); `Ψ_alert_arch`/`_arch_2`/`_inf` (conteos de alerta — `Ψ_alert_arch` tiene un posible bug: usa `IN ('1,6')` como cadena en vez de `IN ('1','6')`); `msg_int()` (bitácora en `p_usupport_rep`); `Ψ_report_mov_perday`/`_2`/`_3` (reportes de movimientos).

**Clase `doc_Ψ` (`includes/Ψ-upload.php`):** patrón cuádruple (`edit_docs_Ψ_X` → `edit_process_X` → `process_docs_update_Ψ_X` → `update_docs_Ψ_X` + `docs_destroy_Ψ_X`) repetido para cuatro slots de documento, todos restringidos a PDF (máx. 150 MB): **I** (inicial, `p_usupport`), **A** (anexo, `p_usupport`), **B** (respuesta, `p_usupport`), **I-Act** (anexo de acta, `p_archive`).

---

#### Módulo Γ (Gamma) — Compartido

Confirmado activo en el menú principal (`RC/layouts/menu.php`, etiqueta **"Compartido"**, → `Γ-control_data_requests.php`). A diferencia del resto de los módulos griegos, Γ **no es un flujo de solicitud/asignación**: es un módulo de **archivo compartido con control de permisos por usuario**, similar a compartir un documento por Drive — cualquier usuario sube un archivo con un "No. de Oficio/Asunto" y decide, uno por uno, qué usuarios pueden verlo.

**Bootstrap:** `load.php` carga `Γ-unknown.php` (~10 KB) y `Γ-upload-doc.php` (~12 KB, clase `DocsΓ`). Cada página incluye además `Γ-a-data.php` (contexto de usuario/área y decodificación de parámetros de URL).

**Tabla central:** `gene_docs_rc` (`file_title`, `file_detail`, campos de archivo cifrados con `encri_d_form`, `us_add`, `us_dept`, `check_disable`). Tablas satélite:

| Tabla | Uso |
|---|---|
| `gene_docs_perm` | Permisos de acceso: qué usuario puede ver qué archivo, quién lo compartió |
| `gene_docs_view` | Bitácora de vistas (contador por usuario/depto) |
| `gene_docs_log` | Historial de eventos (agrega/edita/elimina/comparte/quita compartir) |

**Flujo:**

```
Γ-control_data_requests (bandeja "Mis documentos subidos")
        │
        ├─ Γ-add_doc            → sube PDF nuevo → INSERT gene_docs_rc
        ├─ Γ-edit_doc           → edita título/detalle o reemplaza el PDF
        ├─ Γ-perms_doc          → comparte el archivo con otro usuario
        ├─ Γ-view_attached      → visualiza el PDF y registra la vista
        ├─ Γ-view_history       → lista quién y cuántas veces vio el archivo
        ├─ Γ-log_history        → bitácora de eventos del archivo
        └─ Γ-delete_request_doc → inhabilita el archivo (soft-delete)

Γ-control_sub_data_requests ("Compartido" — lo que ME compartieron)
        │
        ├─ Γ-view_sub_attached / Γ-view_sub_history → ver/vistas, solo lectura
        └─ Γ-delete_sub_perm_doc / Γ-delete_perm_doc → revocar el permiso
```

**Páginas agrupadas por función:**

| Grupo | Páginas | Función |
|---|---|---|
| Bandeja propia | `Γ-control_data_requests.php` | Entrada del menú; archivos subidos, con peso total, permisos y vistas |
| Alta / edición | `Γ-add_doc.php`, `Γ-edit_doc.php` | Subir PDF nuevo (máx. 150MB) / editar o reemplazar |
| Compartir / permisos | `Γ-perms_doc.php`, `Γ-perms_sub_doc.php`, `Γ-delete_perm_doc.php`, `Γ-delete_sub_perm_doc.php` | Otorgar y revocar acceso por usuario |
| Bandeja recibida | `Γ-control_sub_data_requests.php`, `Γ-view_sub_attached.php`, `Γ-view_sub_history.php` | Vista de "lo que me compartieron", solo lectura |
| Visualización / historial | `Γ-view_attached.php`, `Γ-view_history.php`, `Γ-log_history.php` | Ver el PDF, ver quién lo vio, bitácora de cambios |
| Baja | `Γ-delete_request_doc.php` | Inhabilita (soft-delete) el archivo original |

**Funciones principales** (`Γ-unknown.php`): `find_by_id_Γ`, `update_docs_Γ`, `delete_request_docs_Γ`, `log_Γ`, `permissions_view`/`permissions_view_update` (alta/edición de permisos), `filt_perm_info_a/b` (evita duplicar permisos), `join_Γ_sum_perms/views/sub_views`, `insert_log_a_Γ`/`update_log_a_Γ` (vistas con ventana anti-spam de 10 min). Clase `DocsΓ`: `upload_docs_Γ_i`/`process_docs_Γ_i` (alta), `edit_docs_Γ_i`/`process_docs_update_Γ_i` (reemplazo).

---

#### Módulo Π (Pi) — Jurídico

Único módulo griego, junto con Δ, confirmado activo en el menú (`RC/layouts/menu.php`, entrada **"Juridico"** → `Π-control_data_requests.php`). Gestiona la recepción, asignación y atención de **oficios jurídicos** (peticiones formales de otras dependencias u oficialías hacia el área Jurídica), con control de permisos, sub-asignación en cadena, historial de acciones y registro de vistas. Es una copia adaptada de la plantilla genérica de Δ, con el mismo esqueleto de tablas y funciones renombradas con sufijo `_Π`.

`RC/includes/load.php` carga exactamente `Π-unknown.php` y `Π-upload-doc.php`.

**Conceptos de dominio:**

| Concepto | Significado |
|---|---|
| **Oficio** (`pi_docs_rc`) | Petición jurídica dada de alta, con asunto, número de oficio, datos del particular, PDF adjunto y fecha límite |
| **Origen** (`pi_origin`) | Catálogo de dependencias externas que remiten oficios (opcional al dar de alta) |
| **Turno / No. Interno** (`data_id_int`) | Folio `SDGRC/{turno}/{mes}/{año}`, calculado por `auto_turn_Π()` |
| **`record`** | Identificador lógico (encriptado) que enlaza un oficio con sus permisos, vistas y log — no es el `id` autoincremental |
| **Asignación / permiso** (`pi_docs_perm`) | Relación N:M que determina quién puede ver y atender un oficio |
| **`data_solu`** | Estado del oficio: `1` Abierto, `2` En Proceso, `4` Solucionado, `6` Editado, `9` Cancelado/Cerrado, `10` Rechazado |
| **`check_asign`** | Estado de la asignación: `0` Nuevo, `1` Aceptado, `2` Rechazado, `3` Eliminado |
| **`check_disable`** | Marca de eliminación lógica del oficio por su propio autor |

**Flujo de negocio (paso a paso):**

```
1. ALTA — Π-add_doc.php
   Sube un oficio: asunto, No. de oficio, datos del particular,
   origen (opcional), fecha límite y PDF.
   → INSERT pi_docs_rc (data_solu='1', check_asign='0'), folio SDGRC/N/MM/AAAA
        │
        ▼
2. BANDEJA PROPIA — Π-control_data_requests.php (entrada del menú)
        │
        ▼
3. ASIGNACIÓN INICIAL — Π-perms_doc.php (mismo depto)
   o Π-perms_depto.php → Π-perms_doc_dept.php (otro departamento)
   → INSERT/UPDATE pi_docs_perm (perm='1')
        │
        ▼
4. BANDEJA DEL ASIGNADO — Π-control_sub_data_requests.php
   ("Asignado") o _sup ("Supervisión", solo roles 1/6)
        │
        ▼
5. REVISIÓN — Π-rev_sub_attached.php (Aceptar/Rechazar)
      ├─ Acepta → check_asign='1', data_solu='1'
      └─ Rechaza → Π-reject_sub_attached.php → data_solu='10', check_asign='2'
        │ (aceptado)
        ▼
6. SUB-ASIGNACIÓN (opcional, encadenable) — Π-perms_sub_doc.php / _dept
        │
        ▼
7. ATENCIÓN — Π-doc_attached_end.php
      a) "Poner en proceso" → data_solu='2'
      b) Anexar/reemplazar PDF de respuesta → file_attach='1', data_solu='2'
      c) Finalizar: "Solucionado" (data_solu='4') o "Cancelado/Cerrado" (data_solu='9')
        │
        ▼
8. CONSULTA POSTERIOR
   Π-view_attached.php / Π-view_sub_attached.php, Π-log_history.php,
   Π-view_history.php / Π-view_sub_history.php (límite de 1 conteo/minuto)
```

Rutas alternas: editar mientras no se acepta (`Π-edit_doc.php`, `data_solu='6'`), inhabilitar (`Π-delete_request_doc.php`), retirar asignación (`Π-delete_perm_doc.php` y variantes `_sub`). Catálogo independiente de **"Origen"** (dependencias externas, `pi_origin`) con su propia alta/edición/historial.

**Duplicación estructural — patrón `_sup`:** buena parte del flujo de atención (pasos 4-7) existe **por duplicado**, en un archivo normal y un gemelo con sufijo `_sup`, casi línea por línea idénticos — solo cambia el enlace de "Regresar". Se conserva además `Π-perms_sub_doc-Backup.php` (histórico, título distinto) y `Π-b-data.php` (fragmento huérfano de 12 líneas, código muerto). Curiosidad de plantilla: `Π-edit_doc.php` invoca `find_acto_Σ()`, función que pertenece al módulo Σ — residuo de haber clonado ese archivo sin limpiar la llamada.

**Páginas agrupadas por función (50 páginas):**

| Grupo | Páginas principales | Cant. |
|---|---|---|
| Include compartido | `Π-a-data.php` | 1 |
| Código huérfano | `Π-b-data.php` | 1 |
| Alta y edición de oficio | `add_doc.php`, `edit_doc.php`, `delete_request_doc.php` | 3 |
| Bandejas / listado | `control_data_requests.php`, `control_sub_data_requests.php` + `_sup`, `control_sub_data_assign.php` | 4 |
| Asignación inicial | `perms_doc.php`, `perms_depto.php`, `perms_doc_dept.php`, `delete_perm_doc.php` | 4 |
| Aceptación / rechazo | `rev_sub_attached.php` + `_sup`, `reject_sub_attached.php` + `_sup` | 4 |
| Sub-asignación | `perms_sub_doc.php` + `_sup`, `perms_sub_doc_dept.php` + `_sup`, `perms_sub_dept.php` + `_sup`, `perms_sub_doc_end.php`, `-Backup.php`, `delete_sub_perm_doc*.php` | 10 |
| Atención y respuesta | `doc_attached_end.php` + `_sup`, `end_sub_process_doc.php` + `_sup`, `end_sub_solved_doc.php` + `_sup`, `end_sub_cancel_doc.php` + `_sup` | 8 |
| Consulta, historial y vistas | `view_attached.php`, `view_sub_attached.php` + `_sup`, `log_history.php`, `view_history.php`, `view_sub_history.php` + `_sup` | 7 |
| Búsqueda | `search_application_a/b.php` | 2 |
| Catálogo de Origen | `control_origin.php` + `_adm`, `add_origin.php`, `edit_origin.php` + `_adm`, `log_ori.php` | 6 |

**Tablas de BD reales:** `pi_docs_rc`, `pi_docs_perm`, `pi_docs_view`, `pi_docs_log`, `pi_origin`, `pi_ori_log`, `users`, `user_carg`, `user_area`, `places`.

**Funciones principales de `includes/Π-unknown.php`:** `auto_turn_Π()`; `update_docs_Π(...)` (edición, marca `data_solu='6'`); `delete_request_docs_Π(...)` (soft-delete); `accept_request_docs_Π`/`reject_request_docs_Π`; `end_sub_process_docs_Π`/`end_sub_success_docs_Π`/`end_sub_cancel_docs_Π`; `permissions_Π_view`/`_view_update` (asignación en `pi_docs_perm`); familia `filt_Π_perm_info_a/b`, `filter_Π_perms`, `filt_sub_Π_perm_info_a/b/c` (evitan doble asignación); `log_Π`/`log_dep_Π`; `users_doc_perm_Π`/`users_sub_doc_perm_Π`/`_sup` (usuarios elegibles para asignación); familia `join_Π_sum_*`/`join_Π_view_comp_*` (contadores de bandejas); `insert_log_a/b_Π`, `update_log_a/b_Π` (conteo de vistas, sin duplicar dentro de la misma ventana de tiempo).

**Funciones principales de `includes/Π-upload-doc.php`** (clase `Docs_Π`): `file_ext()` (solo PDF); `upload_docs_Π_i`/`process_i`/`insert_docs_i` (alta del PDF inicial, ruta `uploads/docs/gene/I/{área}/{año}/{mes}`); `edit_docs_Π_i`/`edit_process_i`/`update_docs_Π_i`/`docs_destroy_Π_i` (reemplazo del PDF inicial, `data_solu='6'`); `edit_docs_Π_f`/`edit_process_f`/`update_docs_Π_f`/`docs_destroy_Π_f` (anexo/reemplazo del PDF de respuesta, `file_attach='1'`, `data_solu='2'`).

**Otros hallazgos:** el mensaje de error de tamaño dice "150MB" pero la comparación real en código es `$file['size'] > 1200000000` (~1.14 GB) — inconsistencia heredada de la plantilla común. El rol `3` (usuario operativo) tiene una ruta de UI reducida en `Π-doc_attached_end.php`: no ve el botón de sub-asignar y su condición de finalización siempre exige archivo anexo, a diferencia de los roles `1`/`2`/`6`.

---

#### Módulo Ξ (Xi) — Bitácora de mantenimiento programado de equipos/objetos

A diferencia del resto de los módulos griegos, **Ξ no implementa el flujo de "solicitud de documentos por área"**: no hay solicitante/asignación/respuesta ni permisos por departamento. Es un sistema de **catálogo + registro de mantenimiento programado**: se define un "Objeto" a mantener, un "Tipo de Mantenimiento" y un "Tiempo" (periodicidad), y el "Registro" resultante calcula y guarda la fecha del próximo mantenimiento.

Un comentario deshabilitado en `Ξ-a-data.php` (`//if ($area === '1') //Sistemas`) sugiere que el módulo se diseñó para uso exclusivo de Sistemas/Informática — consistente con que el catálogo "Marca/Modelo" permite adjuntar una foto del modelo, típico de un inventario de equipo. Ese control de acceso está **comentado y por lo tanto inactivo**: hoy cualquier usuario con `page_require_level(9)` puede operar el módulo.

**Catálogos y entidad principal:**

| Tabla | Catálogo / entidad |
|---|---|
| `xi_mark` | Marca (con imagen adjunta) |
| `xi_model` | Modelo (ligado a una Marca, con imagen) |
| `xi_objet` | Objeto (el bien a mantener) |
| `xi_type` | Tipo de mantenimiento |
| `xi_time` | Tiempo / periodicidad |
| `xi_situation` | Situación (catálogo anidado) |
| `xi_record_m` | **Registro** — enlaza Objeto + Tipo + Tiempo + Detalle, con fecha calculada del próximo mantenimiento |
| `xi_*_log` (una por cada tabla) | Historial/auditoría de altas y ediciones |

No se detectó acoplamiento cruzado activo con otro módulo: todas las consultas apuntan a tablas `xi_*`. `Ξ-a-data.php` sí conserva, comentados y sin ejecutar, bloques copiados de la plantilla de Π.

**Navegación:** `Ξ-control_inicio.php` enlaza "Agregar Registro", "Tipo Objeto", "Tipo Mantenimiento" y "Tipo Tiempo"; Marca/Modelo y Situación son accesibles de forma anidada (segundo nivel), no huérfanos.

**Páginas agrupadas por función (34, sin variantes históricas):**

| Grupo | Función |
|---|---|
| Inicio / listado | `control_inicio.php` — menú del módulo + listado paginado de Registros del área |
| Alta | `add_register/mark/model/objet/type/time/situation.php` — formularios por catálogo (`add_model` incluye imagen) |
| Control / listado | `control_mark/model/objet/type/time/situation.php` |
| Edición | `edit_register/mark/model/objet/type/time/situation.php` |
| Historial | `log_register/mark/model/objet/type/time/situation.php` |
| Vista de detalle | `view_register/mark/model/objet/situation.php` (no existen `view_type`/`view_time`) |
| Datos compartidos | `Ξ-a-data.php` |

**Funciones principales:** `log_mark_Ξ`/`log_model_Ξ`/`log_objet_Ξ`/`log_type_Ξ`/`log_time_Ξ`/`log_situation_Ξ`/`log_register_m_Ξ` (auditoría por catálogo); `log_dep_Ξ` (código muerto, sin llamadores); `find_all_mark/model/objet/type/time/situation_Ξ` (listados); `find_mark/model/situation/time/main/obj_Ξ` (por id).

**Clase de subida (`Ξ-upload-mod.php`, `Model_Ξ`):** solo imágenes (jpg/jpeg/png, máx. ~150 MB), guarda en `uploads/xi/model/{año}/{mes}`, inserta en `xi_model` — es la única entidad de Ξ con archivo adjunto.

---

#### Módulo Ω (Omega) — Control de artículos y entregas

El código activo de Ω es un **mini-almacén de artículos** (`om_item`, `om_mark`, `om_unit`, `om_unit_adjus`) con flujo de aprobación de cantidades, más un registro simple de "Entregas" (`om_delivery`) a lugares/oficialías — distinto del patrón de solicitud/respuesta documental del resto de los módulos griegos. Un comentario deshabilitado en `Ω-a-data.php` (`//Informatica y Oficialia de Partes`, áreas `1`/`23`) es el único indicio del área real; ese control de acceso está inactivo.

**Tablas activas:** `om_delivery`, `om_item`, `om_mark`, `om_unit`, `om_unit_adjus` y sus respectivas `om_*_log`.

**Hallazgo 1 — acoplamiento muerto con Π:** `includes/Ω-unknown.php` contiene un bloque completo (~30 funciones: `accept_request_docs_Ω`, `reject_request_docs_Ω`, `filt_Ω_perm_info_*`, `permissions_Ω_view*`, etc.) que opera contra `pi_docs_rc`/`pi_docs_perm`/`pi_docs_view`/`pi_docs_log` (tablas de **Π**). Verificado que **ninguna** de estas funciones se invoca desde las 22 páginas de Ω — copy-paste completo de `Π-unknown.php` nunca adaptado, sin consecuencia práctica.

**Hallazgo 2 — acoplamiento activo con Π:** `Ω-a-data.php`, incluido por 20 de las 22 páginas, **sí ejecuta en cada carga de página** `users_doc_perm_Π()`, `users_sub_doc_perm_Π()`, `find_all_area_Π()` (solo tocan tablas genéricas, sin corromper datos, pero duplican funciones `_Ω` ya existentes sin usar) y **dos `SELECT` reales contra `pi_docs_rc`** con un id que en realidad pertenece a `om_unit`/`om_item`/`om_mark` — casi nunca encuentra nada útil y el resultado no se usa en ningún lado (había una verificación de dueño de registro planeada con la tabla equivocada, pero quedó deshabilitada antes de causar el bug).

**`Ω-store.php` (~5.6 KB) — implementación huérfana/anterior de Omega:** no está incluida por ningún `load*.php` vigente (comentada en los tres) ni referenciada por ninguna página `RC/Ω-*.php`. Gira en torno a `o_mod_sto` (registro de documento + imagen con datos de "subsidio") y además consulta **tablas de Δ** (`d_sub_cont_doc`, `d_log_view`, `d_type_doc`, `d_type_concept`, `d_dependencies`) — un segundo caso de copy-paste cruzado, esta vez de Δ. Todo indica que fue el diseño original de Ω (probablemente para trámites de "subsidios") antes de reconstruirse alrededor de `om_*`. **Riesgo si se reactivara:** define `auto_turn_Ω()` con firma distinta a la de `Ω-unknown.php` — colisionarían con error fatal de PHP por redeclaración de función.

**Páginas agrupadas por función (22):**

| Grupo | Páginas | Función |
|---|---|---|
| Entregas | `add_delivery.php`, `control_delivery.php` | Alta y listado de "Registro de Entrega" (`om_delivery`) — única pareja independiente de `Ω-a-data.php` |
| Artículos | `add_item.php`, `control_item.php`, `edit_item.php`, `log_item.php` | CRUD + historial de `om_item` |
| Marcas | `add_mark.php`, `control_mark.php`, `edit_mark.php`, `log_mark.php` | CRUD + historial de `om_mark` |
| Unidades | `add_unit.php`, `control_unit.php`, `edit_unit.php`, `log_unit.php`, `rev_unit_appro.php` | Alta/edición/historial de cantidades + aprobación que suma al stock del artículo |
| Ajustes de unidad | `add_unit_adjus.php`, `control_unit_adjus.php`, `edit_unit_adjus.php`, `log_unit_adjus.php`, `rev_unit_appro_adjus.php` | Mismo patrón para ajustes de inventario |
| Datos compartidos | `Ω-a-data.php`, `Ω-b-data.php` | Contexto (con el acoplamiento a Π); helper aislado sin relación con otros módulos |

**Funciones principales (solo las efectivamente usadas por páginas de Ω):** `find_table_Ω`/`find_by_id_Ω` (lectura genérica); `log_item_Ω`/`log_mark_Ω`/`log_unit_Ω`/`log_unit_adjus_Ω` (auditoría); `find_item_Ω`/`find_item_app_Ω`; `edit_item_Ω` (actualiza stock tras aprobar unidades); familia `ent_join_table_0..3_Ω` (listado de `om_delivery`, marcadas como "Prueba" en el código).

**Clase de subida (`Ω-upload.php`, clase `Arch`):** maneja dos archivos simultáneos (imagen + `.7z`) para `o_mod_sto` — se carga en `load.php`/`loadOLD.php`/`firstload.php` pero **comentada en los tres**, no activa en ningún camino de carga actual (coherente con que ninguna página viva de Ω maneja subida de archivos).

---

#### Módulo Σ (Sigma) — Bitácora de Aclaración/Rectificación/Corrección de Actas

Σ gestiona la bitácora del trámite administrativo-judicial por el cual se corrige un dato incorrecto en un acta (nacimiento, matrimonio, divorcio, defunción, reconocimiento) — errores de nombre, fecha, CURP, etc. No es el flujo genérico "área pide a área": es un dominio propio con cuatro tipos de procedimiento (`tip_process`: 1-Aclaración, 2-Rectificación Particulares, 3-Rectificación Registro Civil, 4-Corrección) y estados de avance (`doc_sol`: 1/6-ingresada, 2-en proceso, 4-finalizada, 9-inhabilitada).

**Bootstrap:** `load.php` carga `Σ-unknown.php` (~5 KB) y `Σ-upload-doc.php` (~15 KB, clase `DocsΣ`). Cada página incluye además `Σ-a-data.php` (catálogos `tip_act`/`tip_acto`/`user_area`).

**Tabla central:** `s_binnacle_rc` (`tip_process`, `tip_acto_s`, `tip_acto`, datos del solicitante y de la persona en el documento, `file_num_int`, `file_num_jud`, `us_assign`/`are_assign`, `doc_sol`, `check_name`). Bitácora: `s_binnacle_log`.

**Hallazgo — `includes/Σ-add_doc_judge.php` (32 KB, el archivo más reciente del grupo, modif. 2026-01-30):** confirmado que **no se carga** desde `load.php`. Es una copia casi idéntica pero divergente de la página real y activa `RC/Σ-add_doc_judge.php` (nivel raíz) — un archivo huérfano/backup de desarrollo guardado por error en `includes/`, no una librería reutilizable. El sistema real usa exclusivamente la página de nivel raíz.

**Σ está relacionado con los Juzgados Civiles (módulo ¤):** la página activa `Σ-add_doc_judge.php` ("Agregar Juicio") es una variante especializada de `Σ-add_doc.php`: cuando el trámite es de tipo Aclaración, consulta un endpoint externo (`endpointConcection/nacimento.php`, `matrimonio.php`, `divorcio.php` + `*Mapper.php`) para traer los datos oficiales del acta por número, e **inserta directamente en `rc_jucio` y `rc_jucio_compa`** (tablas de ¤), vinculando ambos registros vía `rc_jucio.id_binnacle_rc = s_binnacle_rc.id`. `find_acto_Σ($id)` (catálogo `tip_acto`) es compartida por Σ, ¤ y Γ. `Σ-edit_doc_judge.php` llama `¤_get_by_binnacle()` (definida en `¤-judgment.php`) — dependencia cruzada en ambos sentidos entre Σ y ¤.

**Flujo:**

```
Σ-control_data_requests (bandeja: ingresada / en proceso / cerrada / inhabilitada)
        │
        ├─ Σ-add_doc         → alta genérica (Rectificación/Corrección)
        ├─ Σ-add_doc_judge   → alta especializada de Aclaración con acta real
        │                       (consulta endpointConcection/* → INSERT s_binnacle_rc + rc_jucio + rc_jucio_compa)
        ├─ Σ-edit_doc / Σ-edit_doc_judge → edición de datos / del lado "juicio"
        ├─ Σ-reply_doc       → libera a "en proceso" o finaliza
        ├─ Σ-delete_doc      → inhabilita el trámite
        ├─ Σ-view_doc        → vista de detalle
        └─ Σ-search_application_a/b → búsqueda por nombre/apellidos
```

**Páginas agrupadas por función:**

| Grupo | Páginas | Función |
|---|---|---|
| Bandeja / entrada | `Σ-control_data_requests.php` | 4 tablas: ingresada, inhabilitada, en proceso, cerrada |
| Alta | `Σ-add_doc.php`, `Σ-add_doc_judge.php` | Alta genérica vs. con vínculo a acta real (juicio) |
| Edición | `Σ-edit_doc.php`, `Σ-edit_doc_judge.php` | Datos del trámite vs. del juicio vinculado |
| Avance / cierre | `Σ-reply_doc.php`, `Σ-delete_doc.php` | Liberar/finalizar, o inhabilitar |
| Consulta | `Σ-view_doc.php`, `Σ-control_select.php` | Detalle y selector por tipo de procedimiento |
| Búsqueda | `Σ-search_application_a/b.php` | Búsqueda por nombre/apellidos |
| Huérfano | `includes/Σ-add_doc_judge.php`, `Σ-add_doc-Respaldo-Archivo.php` | Copias no cargadas / respaldo explícito |

**Funciones principales** (`Σ-unknown.php`): `table_all_Σ`/`table_inhab_Σ` (listados por estado), `find_user_Σ`, `find_depto_Σ`, `find_acto_Σ` (catálogo `tip_acto`), `update_docs_Σ_a_1/_2`, `log_Σ`, `update_process_Σ`, `Σ_find_filter_b`/`Σ_count_find_filter_b`. Clase `DocsΣ`: `upload_docs_Σ_a`/`process_docs_Σ_a` (alta, 40 campos posicionales), `process_docs_update_Σ_i` (reemplazo de archivo).

---

#### Módulo ø — Control de Oficios (Jurídico)

No hay un nombre de módulo declarado explícitamente en el código. La evidencia más fuerte —`$page_title = 'Control de Oficios'`, el campo `Oficialia` con placeholder `"Ej. Oficialía Segunda del Registro Civil"`, y el condicional `$user['user_dept'] === '21'` con comentario `// tabla solo para el area de Juridico`— apunta a que ø es el flujo de **oficios recibidos de las Oficialías y atendidos por el área Jurídica** (departamento `21`). El campo `ofi_ans` (que dio la pista inicial) no es "oficialía asignada" sino el **estado del oficio**: `0` recién creado, `1`/`3` pendiente, `2` en revisión/contestado, `9` negado, `10` finalizado, `NULL` inhabilitado.

**`load.php`** (línea 70) carga únicamente `ø-unknown.php`, de forma aislada (después de los módulos de seguridad, no junto al resto de griegos). **`ø-upload-doc.php` no se incluye en ningún punto del bootstrap.**

**Por qué `ø-upload-doc.php` pesa ~36 KB pese a no cargarse:** es una copia casi literal de `Δ-upload-doc.php`, nunca adaptada. Toda la clase `DocsUp` conserva el sufijo `_Δ_` en sus métodos e inserta/actualiza contra **tablas de Δ** (`D_cont_doc`, `d_sub_cont_doc`, `d_pdf_data`), no contra las tablas reales de ø (`va_doc`, `va_doc_ans`). La única función renombrada a `_ø` (`upload_docs_Δ_ø`) tiene 37 parámetros posicionales y referencia variables no declaradas en su propio scope — quedó a medio adaptar. Una búsqueda de `new DocsUp()` en todo el repositorio no arroja resultados: **código muerto**. La subida real de archivos en ø vive inline (~40 líneas) en `ø-add_doc.php` y páginas hermanas: `move_uploaded_file()` directo a `uploads/docs/ø/Data-A/{año}/{mes}/`, con conversión de imágenes a PDF vía Dompdf cuando el archivo no es PDF nativo.

**Archivos huérfanos relacionados:** 9 plantillas `*-View_helper*.php` en `docs/va/`, `docs/va_admin/` y `libs/generate/` que replican visualmente los helpers de generación de PDF, pero ninguna está referenciada desde el código activo — los `ø-generate_helper*.php` reales construyen el HTML inline con Dompdf en vez de incluir estas plantillas.

**Nota curiosa:** el módulo `¤` (Juzgados Civiles) tiene páginas (`¤-add_doc.php`, `¤-view_begin.php`, `¤-reply_finalized_doc.php`) con `redirect('ø-control_data_requests', ...)` sin adaptar al copiarse — es decir, **ø sirvió a su vez de plantilla de copia para `¤`**, de la misma manera en que Δ fue la plantilla original de ø.

**Conceptos de dominio:**

| Concepto | Significado |
|---|---|
| **Oficio** (`va_doc`) | Solicitud/documento recibido de una Oficialía, dirigido a Jurídico (`user_dept = 21`) |
| **`select_type`** | Subtipo: `0` solicitud normal, `1` "Cancelar", `2` "Habilitar", `3` "Revisión" (subtipos administrativos sobre un oficio existente) |
| **`ofi_ans`** | Estado/cola del oficio (ver arriba) |
| **`id_atn`** | FK de `va_doc` hacia `va_doc_ans.id` — la respuesta vinculada |
| **`va_doc_ans`** | Respuesta al oficio; nota de modelado: `id_user` en realidad almacena el texto libre "Concepto" de la respuesta, no un id de usuario |
| **Reutilización de PDF** | `ø-add_doc_admin_reused.php` crea un nuevo oficio (`select_type` 1/2) reutilizando el `file_path` de uno ya existente, en vez de subir un archivo nuevo |

**Tablas reales usadas:** `va_doc` (central), `va_doc_ans` (respuestas), lecturas de `users`. Las tablas `D_cont_doc`/`d_sub_cont_doc`/`d_pdf_data` que aparecen en `ø-upload-doc.php` pertenecen a Δ y no se usan realmente (código muerto).

**Páginas de operación agrupadas por función (24 páginas):**

| Grupo | Páginas | Función |
|---|---|---|
| Alta de solicitudes | `add_doc.php`, `add_doc copy.php`, `add_doc_admin.php`, `add_doc_admin_reused.php` | Alta estándar (`select_type=0`); alta administrativa con 3 sub-flujos (`?select=1/2/3`); alta reutilizando un PDF ya subido |
| Control / listado | `control_data_requests.php`, `control_data_requests_admin.php` | Panel principal, colas por `ofi_ans`; la variante `_admin` agrega la cola `ofi_ans=3` |
| Ver / detalle | `view_doc.php`, `view_docB.php` (borrador incompleto), `view_doc_done.php`, `view_doc_done2.php` | Detalle completo (sin `page_require_level`); pantallas de "generando vista previa" tras contestar |
| Responder | `reply_doc.php`, `reply_doc_A.php` (validación con operador aleatorio de Informática), `reply_doc_ans.php`/`_ans2.php` (cierra, `ofi_ans=10`), `reply_finalized_doc.php`, `finalized_doc.php` (pantalla de respuesta para subtipos admin 1/2/3) | Ciclo completo de respuesta y cierre |
| Eliminar | `delete_doc.php` (usuario normal, `ofi_ans=NULL`), `delete_doc_admin.php` (rechazo con comentario, `ofi_ans=9`) | Ninguna borra físicamente la fila |
| Generación de PDF | `generate_helper.php`, `generate_helper_admin.php`, `generate_helper_habilitar.php`, `generate_helper_borrar.php`, `generate_helperfinal.php`, `generate_helperfinal2.php` | Renderizado del oficio como PDF vía Dompdf, HTML inline |

**Funciones principales de `ø-unknown.php`** (13 funciones, todas sobre `va_doc`/`va_doc_ans`/`users`): `table_all_ø`/`table_some_ø`/`table_some_1_ø`/`table_some2_ø` (listados por `ofi_ans`/`select_type`); `find_user_ø`, `find_by_id_ø`, `find_by_id_ans_ø`; `search_informatica()` (usuarios validadores aleatorios para `reply_doc_A.php`); `get_top_ø()` (workaround manual de `insert_id()`); `user_info_ø` (incluye firma de quien respondió); `ø_table_sql_pdf` (usada por todos los `generate_helper*.php`).

---

#### Módulos con Símbolos Especiales (¤, ♤)

Dos módulos adicionales usan símbolos no alfabéticos y no siguen el patrón `-unknown.php`/`-upload.php` de los módulos griegos.

##### Módulo ¤ — Juzgados Civiles

`includes/¤-judgment.php` (~3 KB) se carga en `load.php` junto a los módulos numéricos, no en el bloque griego. Gestiona el **expediente judicial de un procedimiento de Registro Civil** (juicio de aclaración/rectificación sobre un acta): datos del acto original, comparecientes/testigos, y el detalle de "qué dice el acta vs. qué debería decir" usado para redactar la resolución en PDF.

**Tablas** (prefijo `rc_jucio*`, más el puente a Σ):

| Tabla | Uso |
|---|---|
| `rc_jucio` | Expediente: acto, curp, entidad/libro/municipio/tomo/oficialía/acta/año, `time_type` (0=abierto, 1=cerrado), `id_binnacle_rc` (FK a `s_binnacle_rc` de Σ) |
| `rc_jucio_compa` | Comparecientes/promoventes (hasta 2) |
| `rc_jucio_nac` | Datos adicionales de actos de nacimiento |
| `rc_jucio_testigo` | Testigos |
| `rc_jucio_corr` | Detalle de correcciones (columna, error, corrección) |
| `rc_jucio_docs` | Documentos/PDFs anexados |
| `s_binnacle_rc` (de Σ) | Bitácora/solicitud que originó el juicio — puente entre módulos |

**Integración externa:** varias páginas consultan `endpointConcection/nacimento.php`, `matrimonio.php`, `divorcio.php` (con `*Mapper.php`/`*Correcion.php`) — cliente hacia un sistema externo de consulta de actas (comentarios de campo referencian "Cadena de SIRABI"). `¤-generate_helper.php` usa Dompdf para la resolución.

**Páginas agrupadas por función:** Entrada (`¤-main_menu.php`, bandeja de abiertos/cerrados); Alta/vínculo con acta (`¤-add_judge.php`, `¤-add_judge2.php`, `¤-add_doc.php`, `¤-add_docs.php`); Corrección (`¤-omit_change*.php`, `¤-recargar_datos.php`, `¤-cancel_decir.php`); Cierre/estado (`¤-change_this.php`, `¤-cancel.php`); Documentos (`¤-view_doc.php`, `¤-view_pdf.php`, `¤-delete_pdf.php`, `¤-generate_helper.php`); Consulta (`¤-view_begin.php`, `¤-reply_finalized_doc.php`); Datos comunes (`¤-a-data.php`).

**Archivos anómalos:** `¤-begin.php` tiene `$page_title = 'Editado de Brigada'` y no tiene ningún link activo hacia él — contenido de Brigadas copiado bajo el prefijo `¤` por error. `¤-add_judge.php`, `¤-add_judge2.php` y `¤-omit_change*.php` también arrastran `$page_title = 'Registrar Brigada'` como residuo, aunque su contenido sí opera sobre `rc_jucio`/`rc_jucio_corr`. `¤-add_judge copy.php` no es una página — es un stub de clase DTO (`class Nacimiento`), copia residual de uno de los mappers de `endpointConcection/`.

**Funciones principales** (`¤-judgment.php`): `¤_view_open_table`/`¤_view_close_table` (por `time_type`); `¤_view_one_data`/`_by_id`/`_total_data` (detalle del juicio); `¤_view_total_comp` (comparecientes); `¤_get_by_binnacle` (puente hacia Σ); `get_newst_binnacle_rc`/`get_newst_judge_rc` (últimos IDs tras el `INSERT` cruzado Σ→¤); `¤_correcion_by_ids`/`¤_get_correcion` (detalle de correcciones para el PDF).

##### Módulo ♤ — Brigadas Especiales

`includes/♤-Brig.php` (~2.3 KB) se carga en `load.php` junto a `¤-judgment.php`. No está enlazado en el menú activo. Gestiona un flujo de **solicitud y aprobación de "brigadas"** — visitas del Registro Civil a un municipio/lugar en fecha/horario determinados, convocadas por una dependencia externa (`dep_conv`), con servicios solicitados y un PDF adjunto. `♤-main_menu.php` incluye un calendario mensual navegable con indicador de solicitudes por día.

**Tablas:** `11_brig` (fecha, horario, lugar, `dep_conv`, `service`, `e_vobo` visto bueno, `time_type` 0=pendiente/10=finalizada), `11_brig_ans` (respuesta), `11_brig_comment` (comentarios).

**Páginas agrupadas por función:** Entrada/calendario (`♤-main_menu.php`); Alta (`♤-add_registry.php`, con conversión de imagen a PDF vía Dompdf); Respuesta (`♤-add_registry_ans.php`); Edición/baja (`♤-edit_entry.php`, `♤-cancel.php`, solo el creador); Consulta (`♤-view.php`, `♤-view_all.php`, `♤-view_all_done.php`).

**Funciones principales:** `♤_select_all_pending`/`_done` (por `time_type`); `♤_select_all_pending_by_month`/`_pending_by_month`/`_pending_by_day` (filtros de calendario); `♤_get_by_id`/`_id_ans`/`_id_comment`; `♤_find_dates($like)` (conteo de solicitudes por día, para el calendario).

**Relación con `11-Brig.php`** (módulo numérico): dos implementaciones distintas del dominio "Brigadas" sobre tablas completamente separadas, sin solapamiento — ver comparación completa en el Módulo 11 (§3.2). Como evidencia adicional de construcción por copia: `♤-view_all.php` tiene `$page_title = 'Finalizados'` y arrastra una línea comentada `// $inhumation_f = ¤_table_all('rc_jucio',1);` — residuo de copiar `¤-reply_finalized_doc.php` (del módulo de juzgados) sin limpiar del todo.

### 3.3 Dónde Está el SQL de Cada Módulo

Todas las consultas SQL "genéricas" del sistema están centralizadas en **`RC/includes/sql.php`** (~131 KB): funciones PHP que envuelven las consultas SQL, organizadas por secciones correspondientes a cada módulo, y usadas por las páginas de operación para leer y escribir datos.

Adicionalmente, los módulos grandes (`10-Alma.php`, `32-mod-10.php`, `12-Sum.php`) contienen sus propias funciones SQL inline dentro de su archivo de módulo en vez de vivir en `sql.php`.

### 3.4 Bootstrap del Módulo RC

`RC/includes/load.php` carga los módulos en este orden:

```
autoloader Composer
→ data_c.php
→ config.php
→ functions.php
→ session.php
→ upload.php
→ database.php ($db = new MySqli_DB())
→ bridge.php
→ x-block.php
→ paginator.php
→ 0-prueba.php / 0-Fix.php
→ 0-General.php
→ 0-Report.php
→ 1-SA.php
→ 5-Equip.php
→ 6-Digi.php
→ 10-Alma.php
→ 11-Brig.php
→ 12-Sum.php
→ 32-mod-10.php
→ ¤-judgment.php / ♤-Brig.php
→ sql.php
→ g-connect.php
→ Δ, Θ, Ψ, Γ, Π, Ξ, Ω, Λ, Σ (módulos griegos + sus uploads; Ω-upload.php se incluye pero comentada, clase `Arch` inactiva)
→ libs/php/b_ip_data_validate.php (monitoreo de seguridad)
→ libs/php/count_v_*.php (contadores de errores/idle)
→ ø-unknown.php (aislado, al final — no junto al resto de módulos griegos; ø-upload-doc.php NO se incluye en ningún punto)
```

---

## 4. Base de Datos

### 4.1 Conexión

La conexión se realiza mediante la clase `MySqli_DB`, instanciada globalmente como `$db` al cargar `RC/includes/database.php`:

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

> Las constantes de encriptación (`CIPV_C_*`, `ENCK_C_*`) también se definen en `config.php` (ver [§5.5](#55-encriptación-de-datos)).

### 4.2 Clase `MySqli_DB`

**Archivo:** `RC/includes/database.php`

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

```php
global $db;
$result = $db->query("SELECT * FROM users WHERE id = '{$db->escape($id)}'");
$user   = $db->fetch_assoc($result);
```

### 4.3 Funciones de Abstracción (`data.php` / `sql.php`)

**Archivo:** `0-includes_login/data.php`

| Función | Descripción |
|---|---|
| `find_all($table)` | Retorna todos los registros de una tabla |
| `find_by_id($table, $id)` | Busca un registro por su `id` |
| `find_by_sql($sql)` | Ejecuta SQL arbitrario y retorna array de resultados |
| `tableExists($table)` | Verifica si una tabla existe en la BD |

### 4.4 Tablas Principales

#### `users` — Usuarios del sistema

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
| `pla_us` | INT | Lugar/oficialía asignada al usuario (usado por el módulo de Suministros para páginas de "lugar") |

#### `user_log` — Registro de actividad de usuarios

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

#### `user_groups` — Grupos y niveles de usuario

| Columna | Tipo | Descripción |
|---|---|---|
| `id` | INT | Clave primaria |
| `group_name` | VARCHAR | Nombre del grupo/nivel |
| `group_status` | ENUM('0','1') | `'1'` activo, `'0'` desactivado |

#### `0_block_log` — Registro de IPs bloqueadas

| Columna | Tipo | Descripción |
|---|---|---|
| `id` | INT | Clave primaria |
| `ip` | VARCHAR | Dirección IP bloqueada |
| `doc_01` / `doc_02` | VARCHAR | Datos de contexto |
| `block` | ENUM('0','1') | `'1'` = bloqueada |
| `first_mov` / `last_mov` | DATETIME | Fecha del primer/último evento |

#### `log_db` — Log de operaciones en base de datos

| Columna | Tipo | Descripción |
|---|---|---|
| `id_log` | INT | Clave primaria |
| `name_log` / `name_gene` | VARCHAR | Nombre del log/evento y de la operación genérica |
| `pro_code` | VARCHAR | Código de producto/proceso |
| `us_log` | INT | FK a `users.id` |
| `last_log` | DATETIME | Fecha/hora del registro |

#### Tablas del Módulo 10 — Almacén

| Tabla | Descripción |
|---|---|
| `formato_almacen` | Tabla central: cada folio/registro capturado, con fecha, tipo de registro, banco, referencia de depósito, fecha de depósito, `select_type`, `lugar` |
| `format_key` | Rangos de folios (remesas) asignados a un lugar/formato; `process` indica si la remesa fue aceptada; `restantes` lleva el conteo de folios disponibles sin usar |
| `rc_alm_form` | Formatos de Almacén: catálogo de tipos de formato, precios y reglas de longitud mínima/máxima |
| `rc_alm_box` | Cajas físicas de archivo |
| `rc_alm_rem` | Remesas |
| `rc_format_delivery` / `rc_format_delivery_abn` | Entregas de rangos de folios a oficialías |
| `rc_format_oficialia` | Relación formato ↔ oficialía |
| `rc_format_process` | Procesos/estado de trámite de formatos |
| `rc_format_report` | Reportes generados sobre formatos |
| `rc_log_alm` | Bitácora del módulo Almacén |
| `cierre_formato` | Cortes/cierres mensuales de captura |
| `name_doc`, `name_doc_unic`, `name_doc_anot` | Catálogos de tipos de acta/registro por formato (Homologado, Único, Anotaciones) |
| `price` | Tarifas |
| `rc_concept` | Catálogo de conceptos |
| `rc_user_data` | Datos adicionales de usuario relacionados al módulo |

#### Tablas de Catálogos Generales

| Tabla | Descripción |
|---|---|
| `os_list` | Lista de sistemas operativos (id → nombre) |
| `brow_list` | Lista de navegadores (id → nombre) |
| `ocupations` / similar | Catálogo de ocupaciones (usado en inhumaciones) |
| `scholarity` / similar | Catálogo de escolaridades |
| `dependencies` | Catálogo de dependencias o instituciones |
| `places` | Catálogo de lugares/oficialías, con `place`, `pla_ofi_ubi`, `active` |
| `municipality` | Catálogo de municipios |

Ver [§6.5](#65-modelo-de-datos) para las 12 tablas del módulo de Suministros (prefijo `rc_sum_`).

### 4.5 Convenciones de Nomenclatura

| Convención | Descripción |
|---|---|
| Prefijo `rc_alm_` | Tablas del módulo Almacén |
| Prefijo `rc_brig_` | Tablas del módulo Brigadas |
| Prefijo `rc_sum_` | Tablas del módulo Suministros |
| Prefijo `rc_format_` | Tablas de formatos/remesas del módulo Almacén |
| Campo `active` | `'1'` = activo, `'0'` = inactivo en casi todas las tablas de catálogo |
| Campo `id` | Clave primaria auto-incremental en todas las tablas |
| Fechas en `DATETIME` | Formato `YYYY-MM-DD HH:MM:SS` generado por `make_date()` |

### 4.6 Zona Horaria en Base de Datos

Todas las fechas se generan con:

```php
function make_date() {
    return strftime("%Y-%m-%d %H:%M:%S", time());
}
```

La zona horaria del servidor está configurada en `RC/includes/load.php` como `America/Chihuahua`. El servidor MySQL/MariaDB debe tener configurada la misma zona horaria para evitar desfases.

---

## 5. Seguridad

### 5.1 Resumen de Capas de Seguridad

1. Validación de entradas en el login (`auth.php`)
2. Monitoreo de IPs y detección de comportamiento anómalo
3. Contadores de errores con bloqueo progresivo
4. Detección de sesiones inactivas
5. Encriptación de IDs y datos sensibles en formularios y URLs
6. Control de acceso por nivel en cada página protegida

### 5.2 Validación de Entradas en Login

**Archivo:** `auth.php`

| Validación | Detalle |
|---|---|
| Campos no vacíos | Verifica que `username` y `password` tengan valor |
| Longitud de usuario | Entre 6 y 19 caracteres |
| Longitud de contraseña | Entre 5 y 15 caracteres |
| Caracteres permitidos (usuario) | Regex: `[a-zA-Z0-9áéíóúñÁÉÍÓÚÑ_@!#$%]` |
| Caracteres permitidos (contraseña) | Mismo regex |
| Sanitización | `remove_junk()` aplica `htmlspecialchars` + `strip_tags` |

Si cualquier validación falla → se registra un evento y se redirige a `index.php`.

### 5.3 Sistema de Monitoreo de IPs

**Archivos:** `0-libs_login/php/` y `RC/libs/php/`

**`monitoring.php`** registra cada acceso con IP, fecha/hora, navegador, SO y usuario (si está autenticado). Logs en:
```
0-Report/Monitoring/DD-MM-YYYY/[IP].txt
```

**`b_ip_data.php`** escribe datos de la IP actual; **`b_ip_data_validate.php`** valida si la IP está bloqueada antes de procesar cualquier petición → redirige a `403.php` si lo está.

**Bloqueo de IPs:** `block_log($IP, $data_01, $data_02)` (`0-includes_login/data.php`) inserta en `0_block_log`.

### 5.4 Contadores de Errores de Login

**Archivos:** `0-libs_login/php/count_v_err*.php`

| Archivo | Descripción |
|---|---|
| `count_v_err.php` | Incrementa el contador de error por IP |
| `count_v_err_validate.php` | Valida si el contador de IP superó el límite |
| `count_v_err_user.php` | Incrementa el contador de error por usuario |
| `count_v_err_user_validate.php` | Valida si el contador por usuario superó el límite |

`count_v_err.php` se activa con caracteres inválidos en las credenciales; `count_v_err_user.php` cuando las credenciales no coinciden en BD. Al superar el límite → bloqueo temporal y redirección a `403.php`.

### 5.5 Detección de Sesiones Inactivas

**Archivos:** `0-libs_login/php/count_v_idle*.php`

`isLoginSessionExpired()` en `functions.php` verifica expiración según `$_SESSION['loggedin_time']`:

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

> **Nota:** `$login_session_duration = 5` es el valor del archivo fuente actual — llamativamente bajo; verificar si es intencional o un valor de prueba sin ajustar antes de asumir el comportamiento en producción.

### 5.6 Encriptación de Datos

**Archivo:** `RC/includes/functions.php`

El sistema usa **OpenSSL** con varios esquemas según el contexto:

| Función | Uso | Constantes |
|---|---|---|
| `encri_d_block($str)` / `decri_d_block($str)` | Encriptación general de bloques de datos (IDs y datos sensibles) | `CIPV_C_4` / `ENCK_C_4` |
| `spec_cha_e($str)` / `spec_cha_d($str)` | Encriptación segura para **URLs** — reemplaza `+`, `=`, `/` por `-`, `,`, `_` | `CIPV_C_2` / `ENCK_C_2` |
| `encri_d_form($str)` / `decri_d_form($str)` | Encriptación para campos **hidden** de formularios | `CIPV_C_3` / `ENCK_C_3` |

```php
$cifrado    = encri_d_block($valor);
$id_url     = spec_cha_e($id);           // Encriptar para poner en URL
$id_real    = spec_cha_d($_GET['id']);   // Desencriptar desde URL
// En el formulario:
<input type="hidden" name="id" value="<?= encri_d_form($id) ?>">
$id = decri_d_form($_POST['id']);
```

Las constantes `CIPV_C_*` (cipher) y `ENCK_C_*` (key) se definen en `RC/includes/config.php`. Hay 4 juegos independientes (`1` reservado, `2` URLs, `3` formularios, `4` bloques generales).

El módulo de Suministros reutiliza este mismo mecanismo (`encri_d_block`/`decri_d_block`) para cifrar el código de confirmación de entrega de cada oficialía (`rc_sum_lugar_codigo.codigo`) — el valor debe poder descifrarse para mostrarlo, por eso se cifra en vez de hashearse.

### 5.7 Control de Acceso por Nivel

**Función:** `page_require_level($nivel)` (`0-includes_login/data.php`)

```php
require_once('includes/load.php');
page_require_level(2); // Solo niveles <= 2 pueden acceder
```

Verifica en orden: (1) usuario activo (`status = '1'`), (2) sesión activa, (3) grupo activo (`group_status = '1'`), (4) `user_level <=` nivel requerido. Si cualquier condición falla → redirige con mensaje de error.

Algunos módulos (p.ej. Suministros) añaden control adicional por `user_dept` dentro de la propia página, además de `page_require_level`.

### 5.8 Sanitización de Entradas

```php
function remove_junk($str) {
    $str = nl2br($str);
    $str = htmlspecialchars(strip_tags($str, ENT_QUOTES));
    return $str;
}
```

Se aplica a **todos** los datos de entrada antes de mostrarlos o procesarlos. `real_escape($str)` (y el equivalente `$db->escape($str)`) escapa cadenas para SQL con `mysqli_real_escape_string`.

### 5.9 Logs Generados

| Ruta | Contenido |
|---|---|
| `0-Report/Monitoring/` | Accesos por IP, organizados por fecha `DD-MM-YYYY/` |
| `0-Report/Block-Auth/` | Intentos de autenticación bloqueados |
| `0-Report/Wrong/` | Errores y rechazos del sistema |
| `RC/0-Report/` | Logs de monitoreo del módulo RC |
| Tabla `user_log` | Logins exitosos y fallidos con IP, OS, navegador |
| Tabla `0_block_log` | IPs bloqueadas por el sistema |
| Tabla `log_db` | Operaciones registradas en la base de datos |
| Tabla `rc_sum_log` | Bitácora de acciones del módulo Suministros |
| Tabla `rc_log_alm` | Bitácora de acciones del módulo Almacén |

---

## 6. Módulo 12 — Suministros (detalle técnico)

Control de insumos de oficina (papelería, limpieza, consumibles) del Registro Civil: catálogo de productos, pedidos de compra, recepción, stock, distribución a los 166 lugares/oficialías, y requisiciones que los lugares levantan hacia Administración.

Todas las páginas viven en `RC/12-*.php`. Todas las funciones de negocio están centralizadas en `RC/includes/12-Sum.php`, cargado desde `load.php` junto con el resto de módulos.

### 6.1 Roles y permisos

El control de acceso no usa una tabla de roles propia: reutiliza `users.user_dept` contra la tabla `user_area` ya existente en el sistema.

| Rol | `user_dept` | Departamento | Qué hace |
|---|---|---|---|
| **Administración** | `8` | Administracion | Catálogo de productos, pedidos de compra, recepción de pedidos, gestión de requisiciones de lugares, códigos de lugar |
| **Almacén** | `10` | Almacen | Distribución a lugares (única función que conserva) |
| **Informática** | `1` | Informatica | Acceso total a todo el módulo (superusuario funcional) |
| **Lugar** (oficialía) | cualquiera, vía `users.pla_us` | — | Genera requisiciones, ve sus entregas recibidas, configura su código de confirmación |

```php
$secure_dep = remove_junk(ucfirst($user['user_dept']));
if ($secure_dep !== '8' && $secure_dep !== '1') {
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php');
}
```

Las páginas de "lugar" filtran por `users.pla_us > 0` en vez de por departamento.

**Nota histórica:** originalmente Almacén recibía los pedidos y Administración solo los generaba. Se reasignó para que Administración controle todo el ciclo pedido→recepción, dejando a Almacén únicamente la distribución. `12-control_stock_al.php` quedó compartida entre ambos departamentos. Detalle en `docs/superpowers/specs/2026-07-06-reasignacion-permisos-admin-almacen-design.md`.

### 6.2 Convención de nombres de archivo

| Sufijo | Significado |
|---|---|
| `_a` | Página exclusiva de Administración |
| `_al` | Página exclusiva de Almacén (histórico; hoy solo distribución) |
| sin sufijo | Página de lugar, o de uso compartido |

### 6.3 Mapa de páginas

**Catálogo y pedidos (Administración):**

| Archivo | Función |
|---|---|
| `12-cat_producto_a.php` | Alta/edición/baja de productos del catálogo (modal + tabla) |
| `12-edit_product.php` | Edición de un producto (formulario de página completa) |
| `12-cargar_stock_a.php` | Carga masiva de stock inicial vía Excel |
| `12-plantilla_stock_a.php` | Descarga la plantilla `.xlsx` en blanco para la carga masiva |
| `12-control_pedidos_a.php` | Hub de Administración: lista de pedidos, enlaces a Nuevo Pedido, Catálogo, Pedidos Pendientes, Requisiciones |
| `12-add_pedido_tabla_a.php` | Alta de pedido: tabla de productos agrupada por tipo, con checkbox + cantidad + buscador |
| `12-add_pedido_a.php` | Versión anterior de alta de pedido (uno-por-uno); ya no está enlazada, se conserva por si se necesita |
| `12-view_pedido_a.php` | Detalle de un pedido (folio, estado, productos solicitados/recibidos) |
| `12-control_pendientes_a.php` | Lista de pedidos con recepción pendiente/parcial |
| `12-recibir_pedido_a.php` | Captura de recepción (cantidades recibidas por línea, vía AJAX a `12-save_recepcion.php`) |
| `12-save_recepcion.php` | Endpoint AJAX que aplica la recepción: suma stock, actualiza `cant_rec`, recalcula estado del pedido |

**Stock y distribución (Administración + Almacén):**

| Archivo | Función |
|---|---|
| `12-control_stock_al.php` | Tabla de existencias con filtros (tipo/estado/buscar) y paginación; botones condicionados por departamento |
| `12-data_stock.php` | Endpoint de datos auxiliares para stock (AJAX) |
| `12-add_distribucion_al.php` | Alta de distribución hacia un lugar (Almacén), con confirmación por código de lugar |
| `12-save_distribucion.php` | Endpoint que guarda la distribución tras validar el código |
| `12-control_distribuciones_al.php` | Historial de distribuciones, con modal de detalle |
| `12-data_distribucion_det.php` | Endpoint AJAX que alimenta ese modal de detalle |

**Requisiciones (Lugares + Administración):**

| Archivo | Función |
|---|---|
| `12-mis_requisiciones.php` | Pantalla del lugar: botón Nueva Requisición, últimas 5 abiertas, últimas 5 cerradas, detalle |
| `12-add_requisicion.php` | Alta de requisición (mismo componente de tabla que Nuevo Pedido) + fecha necesaria + descripción |
| `12-control_requisiciones_a.php` | Bandeja de Administración: todas las requisiciones, filtro por estado, cambio de estado + nota de respuesta |

**Entregas y código de lugar (Lugares):**

| Archivo | Función |
|---|---|
| `12-mis_entregas.php` | Historial de distribuciones recibidas por el lugar del usuario |
| `12-mi_codigo_lugar.php` | El lugar configura/reemplaza su código de 8 caracteres para confirmar entregas |
| `12-control_codigos_lugares_a.php` | Administración ve/resetea el código de cualquiera de los 166 lugares |

**Instalación:**

| Archivo | Función |
|---|---|
| `12-install.php` | Crea las 12 tablas del módulo (`CREATE TABLE IF NOT EXISTS`, seguro de re-ejecutar) |

### 6.4 Flujo completo

```
ADMINISTRACIÓN                    ALMACÉN                      LUGAR
──────────────                    ───────                      ─────
Catálogo de Productos
        │
Nuevo Pedido ──────────────► Pedido (estado: Pendiente)
        │
Control de Pedidos
        │
Pedidos Pendientes
        │
Recibir Pedido ─────────────► Suma stock, pedido pasa a
                                Parcial o Completo
                                                            Nueva Requisición
                                                                    │
Requisiciones de Lugares ◄─────────────────────────────── (Pendiente)
        │
Cambia estado + nota
(En Proceso/Cerrada/Negada/
 Editada/Cancelada)
                                                            Ve el estado y la
                                                            nota en Mis
                                                            Requisiciones
                                                                    │
                              Control de Stock                     │
                                     │                              │
                              Nueva Distribución ──────────────────►│
                              (pide código de confirmación             Ve la entrega en
                               del lugar, resta stock)                 Mis Entregas
```

La requisición **no** dispara automáticamente una distribución — es solo una bandeja de solicitud/respuesta. Cuando Administración la aprueba, Almacén crea la distribución por su cuenta desde `12-add_distribucion_al.php`, como cualquier otra.

### 6.5 Modelo de datos

Las 12 tablas del módulo, con prefijo `rc_sum_`, creadas por `12-install.php`.

**`rc_sum_productos`** — Catálogo: `id`, `prod_nombre`, `prod_clave` (opcional), `prod_precio`, `prod_desc` (opcional), `prod_tipo` (1=Papelería, 2=Limpieza, 3=Consumible/Otro), `prod_unidad` (texto libre), más `us_add`, `us_mod`, `active`, `first_mov`, `last_mov`.

**`rc_sum_pedidos` / `rc_sum_pedidos_det`** — Pedido de compra (folio `PED-{año}-{consecutivo}`) y sus líneas. `ped_estado`: 1=Pendiente, 2=Parcial, 3=Completo, 4=Cancelado. `pedidos_det` guarda `cant_sol` (solicitada) y `cant_rec` (recibida acumulada).

**`rc_sum_recepcion` / `rc_sum_recepcion_det`** — Cada evento de recepción de un pedido (puede haber varios si llega en partes). `recepcion_det` marca `discrepancia` cuando `cant_rec != cant_sol` de esa entrega.

**`rc_sum_stock`** — Existencias actuales por producto (`UNIQUE KEY prod_id`). `sum_update_stock_add()` hace `INSERT ... ON DUPLICATE KEY UPDATE cantidad = cantidad + X` (nunca reemplaza, siempre suma).

**`rc_sum_distribucion` / `rc_sum_distribucion_det`** — Entrega de Almacén hacia un lugar (`dist_lugar` → FK lógica a `places.id`). `dist_estado`: 1=Entregado, 2=Cancelado.

**`rc_sum_requisicion` / `rc_sum_requisicion_det`** — Solicitud de un lugar hacia Administración. `req_estado`: 1=Pendiente, 2=En Proceso, 3=Editada, 4=Cerrada, 5=Negada, 6=Cancelada. `req_nota` es la respuesta de Administración, visible para el lugar.

**`rc_sum_lugar_codigo`** — Código de 8 caracteres por lugar (`UNIQUE KEY lugar_id`), usado para confirmar distribuciones. Columna `codigo` es `VARCHAR(255)` porque guarda el valor **cifrado** (no hasheado, debe poder descifrarse), vía `encri_d_block()`/`decri_d_block()`.

**`rc_sum_log`** — Bitácora genérica: `log_tabla`, `log_ref_id`, `log_accion`, `log_detalle`, `us_log`, `first_mov`. Todas las acciones relevantes llaman a `sum_log(...)`.

### 6.6 Funciones principales de `RC/includes/12-Sum.php`

| Sección | Funciones |
|---|---|
| Catálogo | `sum_all_productos`, `sum_find_producto`, `sum_find_producto_by_clave`, `sum_add_producto`, `sum_update_producto`, `sum_deactivate_producto` |
| Pedidos | `sum_all_pedidos`, `sum_find_pedido`, `sum_pedido_det`, `sum_add_pedido`, `sum_add_pedido_det`, `sum_cancel_pedido`, `sum_pedidos_pendientes` |
| Recepción | `sum_add_recepcion`, `sum_add_recepcion_det`, `sum_update_stock_add`, `sum_update_pedido_det_cant_rec`, `sum_update_pedido_estado`, `sum_recepciones_by_pedido`, `sum_recepcion_det` |
| Stock | `sum_all_stock`, `sum_stock_by_producto`, `sum_stock_resumen`, `sum_stock_where_filtro`, `sum_stock_filtrado_total`, `sum_stock_filtrado` |
| Distribución | `sum_all_distribuciones`, `sum_distribuciones_by_place`, `sum_find_distribucion`, `sum_distribucion_det`, `sum_add_distribucion`, `sum_add_distribucion_det`, `sum_update_stock_sub`, `sum_cancel_distribucion` |
| Requisiciones | `sum_add_requisicion`, `sum_add_requisicion_det`, `sum_requisiciones_by_lugar_abiertas`, `sum_requisiciones_by_lugar_cerradas`, `sum_all_requisiciones`, `sum_find_requisicion`, `sum_requisicion_det`, `sum_cancel_requisicion`, `sum_update_requisicion_estado` |
| Código de lugar | `sum_get_lugar_codigo`, `sum_generar_codigo_lugar`, `sum_set_lugar_codigo`, `sum_check_lugar_codigo`, `sum_all_lugares_con_codigo` |
| Log | `sum_log` |

`sum_add_producto()` retorna el `id` insertado (no un booleano) — es lo que usa `12-cargar_stock_a.php` para encadenar inmediatamente el alta de stock inicial del producto recién creado.

### 6.7 Carga de stock inicial vía Excel

`12-cargar_stock_a.php` + `12-plantilla_stock_a.php`. Usa `PhpOffice\PhpSpreadsheet`.

**Formato esperado** (fila 1 = encabezados exactos): `prod_nombre` (obligatorio), `prod_clave` (opcional), `prod_precio` (numérico), `prod_tipo` (Papelería/Limpieza/Consumible-Otro), `prod_unidad` (texto libre), `cantidad` (entero ≥ 0).

Flujo en dos pasos, usando `$_SESSION['stock_import_preview']`:

1. **Subir** → se parsea con `IOFactory::load()`, se valida fila por fila (encabezados, tipos, numéricos — comas de miles como `"1,300.00"` se limpian antes de validar). Cada fila cae en: **nuevos** (sin coincidencia de `prod_clave`), **actualizar** (coincide con un producto activo, se suma la cantidad al stock existente) o **error** (con motivo). Nada se guarda todavía.
2. **Confirmar** → recorre lo clasificado en sesión y aplica `sum_add_producto`/`sum_update_producto` + `sum_update_stock_add` por fila, con un registro resumen en `rc_sum_log`.

`12-plantilla_stock_a.php` envuelve la generación en `ob_start()`/`ob_end_clean()` antes de escribir el binario del `.xlsx` — necesario porque la cadena de includes de `load.php` puede imprimir *notices* que corrompen un archivo binario si se dejan pasar (causa raíz real detectada en producción: un `?>` de cierre sobrante en `paginator.php`, ya corregido; el buffer queda como red de seguridad general para este tipo de endpoint).

### 6.8 Código de lugar para confirmar entregas

Antes de que Almacén guarde una distribución hacia un lugar, `12-add_distribucion_al.php` pide (vía modal) el código de 8 caracteres de ese lugar y lo valida con `sum_check_lugar_codigo()` **antes** de insertar nada. Si el lugar no tiene código configurado, o no coincide, no se guarda la distribución. El lugar configura su propio código en `12-mi_codigo_lugar.php`; Administración puede verlo/resetearlo desde `12-control_codigos_lugares_a.php`. El valor nunca se registra en claro en `rc_sum_log`.

### 6.9 Specs de diseño originales

Cada pieza de este módulo se diseñó primero como spec antes de implementarse, en `docs/superpowers/specs/`:

- `2026-07-06-reasignacion-permisos-admin-almacen-design.md`
- `2026-07-06-requisiciones-de-lugares-design.md`
- `2026-07-06-codigo-lugar-entrega-design.md`
- `2026-07-07-carga-stock-inicial-excel-design.md`

Ahí está el razonamiento y las alternativas consideradas para cada decisión.

---

## Apéndice — Specs de diseño

Las decisiones de diseño no triviales del sistema se documentan primero como spec, antes de implementarse, en `docs/superpowers/specs/`. Al momento de escribir este documento:

- `2026-07-06-registro-rango-homologado-design.md`
- `2026-07-06-reasignacion-permisos-admin-almacen-design.md`
- `2026-07-06-requisiciones-de-lugares-design.md`
- `2026-07-06-codigo-lugar-entrega-design.md`
- `2026-07-07-carga-stock-inicial-excel-design.md`
- `2026-08-18-alta-masiva-folios-excel-design.md`

Son la referencia primaria del *por qué* de cada decisión; este documento describe el resultado final implementado.
