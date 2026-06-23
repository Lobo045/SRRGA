# SIPIDGRC — Sistema Integral de Procedimientos Internos de la Dirección General del Registro Civil

Sistema web interno para la gestión de procedimientos administrativos del Registro Civil. Administra múltiples módulos operativos: almacén, brigadas, digitalización, inhumaciones, equipos, y módulos especializados (judiciales, oficialías, etc.).

---

## Stack Tecnológico

| Componente | Tecnología |
|---|---|
| Lenguaje | PHP 7+ |
| Base de datos | MySQL / MariaDB |
| Generación PDF | [dompdf/dompdf](https://github.com/dompdf/dompdf) |
| Generación Excel | [phpoffice/phpspreadsheet](https://github.com/PHPOffice/PhpSpreadsheet) |
| Sesiones | PHP nativo (`session_start`) |
| Encriptación | OpenSSL (`openssl_encrypt` / `openssl_decrypt`) |
| Autenticación | SHA1 + sesiones PHP |
| Frontend | HTML5, CSS3, Bootstrap, JavaScript |

---

## Requisitos Previos

- PHP 7.4 o superior
- MySQL 5.7 / MariaDB 10.3 o superior
- Servidor web con soporte PHP (Apache / IIS)
- Composer (para dependencias de vendors)
- Extensiones PHP: `mysqli`, `openssl`, `zip`, `fileinfo`, `gd`

---

## Instalación

1. Colocar el proyecto en la carpeta del servidor web (e.g. `htdocs/SRRGA`).
2. Instalar dependencias en la raíz y en `RC/`:
   ```bash
   composer install
   cd RC
   composer install
   ```
3. Crear la base de datos MySQL y ejecutar el script SQL inicial.
4. Configurar las credenciales de BD en:
   - `0-includes_login/config.php` — sistema de login
   - `RC/includes/config.php` — módulo principal RC
5. Configurar las claves de encriptación en los archivos de configuración (`CIPV_C_*`, `ENCK_C_*`).
6. Verificar que las carpetas de uploads tienen permisos de escritura:
   - `uploads/`
   - `RC/uploads/`
   - `0-Report/`
   - `RC/0-Report/`

---

## Estructura del Proyecto

```
SRRGA/
├── index.php               # Punto de entrada (login)
├── auth.php                # Procesamiento de autenticación
├── clasificar.php          # Redirección por área/departamento
├── home.php                # Redirección post-login
├── logout.php              # Cierre de sesión
├── upload.php              # Endpoint API para carga de archivos
├── 403.php                 # Página de acceso denegado
│
├── 0-includes_login/       # Bootstrap y utilidades del sistema de login
├── 0-layouts_login/        # Plantillas HTML del login
├── 0-libs_login/           # Librerías y monitoreo de seguridad del login
├── 0-Imagenes/             # Imágenes del sistema
├── 0-Report/               # Logs de monitoreo y bloqueos
│
├── RC/                     # Aplicación principal (módulos operativos)
│   ├── index.php
│   ├── home.php
│   ├── includes/           # Núcleo de la app: config, funciones, SQL, módulos
│   ├── layouts/            # Plantillas HTML (header, menú, footer)
│   ├── libs/               # Assets CSS/JS, librerías, generadores
│   └── uploads/            # Documentos e imágenes subidas
│
└── vendor/                 # Dependencias Composer globales
```

---

## Documentación Técnica

| Documento | Descripción |
|---|---|
| [docs/01-ARQUITECTURA.md](docs/01-ARQUITECTURA.md) | Diseño general, patrones y estructura de carpetas |
| [docs/02-AUTENTICACION.md](docs/02-AUTENTICACION.md) | Flujo de login, sesiones y roles |
| [docs/03-MODULOS.md](docs/03-MODULOS.md) | Descripción de cada módulo del sistema |
| [docs/04-BASE-DE-DATOS.md](docs/04-BASE-DE-DATOS.md) | Tablas principales y acceso a datos |
| [docs/05-SEGURIDAD.md](docs/05-SEGURIDAD.md) | Monitoreo, bloqueos y encriptación |
| [docs/06-API.md](docs/06-API.md) | Endpoints API (upload, clasificar) |

---

## Flujo General de una Petición

```
Usuario → index.php → auth.php → clasificar.php → RC/ → RC/home.php
                                        ↓
                              (verificación de área/dept)
```

Para más detalle ver [docs/02-AUTENTICACION.md](docs/02-AUTENTICACION.md).
