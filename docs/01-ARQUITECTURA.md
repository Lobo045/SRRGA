# Arquitectura del Sistema — SIPIDGRC

## Resumen

El sistema sigue un patrón **procedural con OOP selectivo**, basado en **includes**. No usa un framework MVC formal; en cambio, cada página PHP es un script independiente que incluye un archivo de bootstrap (`load.php`) que carga todo el entorno necesario.

---

## Estructura de Carpetas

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
│   ├── auth.php               # Autenticación interna RC
│   ├── functions.php          # Funciones RC (wrapper, helpers extra)
│   │
│   ├── includes/              # Núcleo RC: toda la lógica de negocio
│   │   ├── load.php           # Bootstrap RC: carga todos los módulos
│   │   ├── config.php         # Credenciales BD del módulo RC
│   │   ├── database.php       # Clase MySqli_DB (conexión y queries)
│   │   ├── functions.php      # Funciones utilitarias RC (encriptación, fechas, etc.)
│   │   ├── session.php        # Clase Session RC
│   │   ├── paginator.php      # Clase Paginator para paginación de resultados
│   │   ├── upload.php         # Clases de subida de archivos (Docs, Media y variantes)
│   │   ├── sql.php            # Todas las consultas SQL del sistema (~131 KB)
│   │   ├── 0-General.php      # Módulo: Usuarios, menús, catálogos generales
│   │   ├── 0-Report.php       # Módulo: Reportes generales
│   │   ├── 1-SA.php           # Módulo: Área de Soporte
│   │   ├── 5-Equip.php        # Módulo: Inventario de equipos
│   │   ├── 6-Digi.php         # Módulo: Digitalización
│   │   ├── 10-Alma.php        # Módulo: Almacén (~92 KB)
│   │   ├── 11-Brig.php        # Módulo: Brigadas
│   │   ├── 32-mod-10.php      # Módulo: Inhumaciones / Actas de defunción
│   │   ├── ¤-judgment.php     # Módulo: Juzgados
│   │   ├── ♤-Brig.php         # Módulo: Brigadas especiales
│   │   ├── Δ-unknown.php      # Módulo Δ (Oficialías/judicial)
│   │   ├── Δ-upload-doc.php   # Upload de documentos para módulo Δ
│   │   ├── Θ-unknown.php      # Módulo Θ
│   │   ├── Θ-upload.php       # Upload para módulo Θ
│   │   ├── Ψ-unknown.php      # Módulo Ψ
│   │   ├── Ψ-upload.php       # Upload para módulo Ψ
│   │   ├── Γ-unknown.php      # Módulo Γ
│   │   ├── Γ-upload-doc.php   # Upload de documentos para módulo Γ
│   │   ├── Π-unknown.php      # Módulo Π
│   │   ├── Π-upload-doc.php   # Upload de documentos para módulo Π
│   │   ├── Ξ-unknown.php      # Módulo Ξ
│   │   ├── Ξ-upload-mod.php   # Upload para módulo Ξ
│   │   ├── Ω-unknown.php      # Módulo Ω
│   │   ├── Λ-unknown.php      # Módulo Λ
│   │   ├── Λ-upload.php       # Upload para módulo Λ
│   │   ├── Σ-unknown.php      # Módulo Σ
│   │   ├── Σ-upload-doc.php   # Upload de documentos para módulo Σ
│   │   ├── ø-unknown.php      # Módulo ø
│   │   ├── bridge.php         # Puente de conexión entre módulos
│   │   ├── x-block.php        # Bloqueo de acceso interno RC
│   │   ├── g-connect.php      # Conexión externa / gateway
│   │   └── 0-Fix.php          # Correcciones y parches en caliente
│   │
│   ├── layouts/               # Plantillas HTML reutilizables
│   │   ├── header.php         # Cabecera y navegación principal
│   │   ├── menu.php           # Sistema de menús por rol
│   │   ├── footer.php         # Pie de página
│   │   └── admin_menu.php     # Menú de administración
│   │
│   ├── libs/                  # Assets y librerías del frontend
│   │   ├── css/               # Hojas de estilo
│   │   ├── js/                # JavaScript
│   │   ├── images/            # Imágenes e íconos
│   │   ├── audio/             # Archivos de audio (notificaciones)
│   │   ├── video/             # Recursos de video
│   │   ├── generate/          # Generadores de PDF y reportes
│   │   ├── signature/         # Manejo de firmas digitales
│   │   ├── composer/          # Composer para RC (dompdf, phpspreadsheet)
│   │   └── php/               # Scripts PHP de soporte y monitoreo RC
│   │
│   ├── uploads/               # Archivos subidos por los usuarios
│   │   └── docs/YYYY/MM/      # Documentos PDF organizados por año/mes
│   │
│   └── 0-Report/              # Logs de monitoreo del módulo RC
│
├── vendor/                    # Dependencias Composer globales
├── index.php                  # Punto de entrada raíz → redirige a RC/index.php
├── auth.php                   # Manejador de autenticación raíz
├── clasificar.php             # Enrutador por área/departamento del usuario
├── home.php                   # Redirección post-login
├── logout.php                 # Cierre de sesión y limpieza
├── upload.php                 # Endpoint API REST para carga de archivos
└── 403.php                    # Página de acceso denegado
```

---

## Patrón Arquitectónico

### Procedural con OOP Selectivo

La aplicación no sigue un framework MVC. El patrón dominante es:

- **Código procedural** para toda la lógica de páginas (add, edit, control, view).
- **Clases OOP** para componentes de infraestructura reutilizables:
  - `MySqli_DB` — conexión y abstracción de base de datos
  - `Session` — manejo de sesión y mensajes flash
  - `Paginator` — paginación de resultados
  - `Docs`, `Media` y variantes — subida y gestión de archivos

### Includes-Based Bootstrap

Cada página PHP comienza incluyendo un archivo de bootstrap:

```php
// Páginas de login (raíz)
require_once('0-includes_login/load.php');

// Páginas del módulo RC
require_once('includes/load.php');
```

El bootstrap carga en cascada: autoloader → config → functions → session → database → módulos → sql → seguridad.

---

## Flujo de una Petición HTTP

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

---

## Convención de Nombres de Archivos

### Módulos en `RC/includes/`

| Prefijo | Tipo |
|---|---|
| `0-General.php`, `1-SA.php`, `5-Equip.php`... | Módulos numerados |
| `Δ`, `Θ`, `Ψ`, `Γ`, `Π`, `Ξ`, `Ω`, `Λ`, `Σ`, `ø` | Módulos con letras griegas (especializados) |
| `*-upload.php`, `*-upload-doc.php` | Manejadores de subida de archivos por módulo |

### Páginas de operación en `RC/`

| Patrón de nombre | Operación |
|---|---|
| `0-add_*.php` | Formulario de alta |
| `0-edit_*.php` | Formulario de edición |
| `0-control_*.php` | Vista de listado/control |
| `0-delete_*.php` | Eliminación de registro |
| `0-view_*.php` | Vista de detalle |

---

## Zona Horaria

El sistema usa la zona horaria **America/Chihuahua**, configurada en `RC/includes/load.php`:

```php
date_default_timezone_set("America/Chihuahua");
```

---

## Dependencias Composer

| Paquete | Uso |
|---|---|
| `dompdf/dompdf` | Generación de PDFs desde HTML |
| `phpoffice/phpspreadsheet` | Generación y lectura de archivos Excel |
| `masterminds/html5` | Parsing de HTML5 (requerido por dompdf) |
| `graham-campbell/result-type` | Utilidades de tipos de resultado |

Hay dos instalaciones Composer independientes:
- `0-libs_login/composer/vendor/` — para el sistema de login
- `RC/libs/composer/vendor/` — para el módulo RC (dompdf, phpspreadsheet)
