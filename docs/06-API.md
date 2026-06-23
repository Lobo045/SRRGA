# Endpoints y API — SIPIDGRC

---

## Endpoint: `upload.php`

**Ruta:** `/upload.php`  
**Método:** `POST`  
**Propósito:** Recibir un archivo de datos (texto) y un archivo ZIP de imágenes desde un cliente externo (e.g. aplicación C#).

### Autenticación

Requiere un header `X-Api-Key` con el valor configurado como `API_KEY` en el archivo.

```
X-Api-Key: [valor de API_KEY]
```

Si la clave es incorrecta o ausente → responde `401 Unauthorized`.

### Campos del Request (multipart/form-data)

| Campo | Tipo | Descripción |
|---|---|---|
| `data_file` | Archivo de texto (`.txt`) | Archivo con registros de datos. Máximo **5 MB**. MIME: `text/plain` o `application/octet-stream` |
| `images_zip` | Archivo ZIP (`.zip`) | ZIP con imágenes. Máximo **100 MB**. MIME: `application/zip` o `application/x-zip-compressed` |
| `record_id` | String (POST) | Identificador del registro. Si no se envía, se genera uno automático con `uniqid()` |

### Proceso de Subida

1. Valida método `POST`
2. Valida API Key en header
3. Verifica que llegaron ambos archivos
4. Valida errores de subida de PHP
5. Valida tipos MIME con `mime_content_type()`
6. Valida tamaños
7. Crea carpeta `uploads/[record_id]/images/`
8. Guarda el archivo de texto como `uploads/[record_id]/registrations.txt`
9. Extrae del ZIP solo imágenes válidas (jpg, jpeg, png, gif, bmp, webp) a `uploads/[record_id]/images/`

> Solo se extraen archivos individuales del ZIP (sin rutas internas). Archivos ocultos y extensiones no permitidas son ignorados.

### Respuestas JSON

**Éxito (`200 OK`):**
```json
{
    "status": "ok",
    "message": "Archivos recibidos correctamente.",
    "id": "upload_abc123",
    "txt_path": "uploads/upload_abc123/registrations.txt",
    "images_path": "uploads/upload_abc123/images/",
    "images_extracted": 15
}
```

**Errores:**

| Código HTTP | `status` | Causa |
|---|---|---|
| `405` | `error` | Método no es POST |
| `401` | `error` | API Key inválida o ausente |
| `400` | `error` | Archivos faltantes, MIME incorrecto, tamaño excedido, ZIP sin imágenes válidas |
| `500` | `error` | Error al crear directorio o al guardar archivos en disco |

**Estructura de error:**
```json
{
    "status": "error",
    "message": "Descripción del error."
}
```

### Estructura de Archivos Generada

```
uploads/
└── [record_id]/
    ├── registrations.txt    ← archivo de datos
    └── images/
        ├── foto1.jpg
        ├── foto2.png
        └── ...
```

### Helper Functions Internas

```php
respond(int $httpCode, string $status, string $message, array $extra = [])
// Emite JSON y termina la ejecución

check_upload_error(array $file, string $fieldName)
// Valida errores de subida de PHP, llama respond() si hay error
```

---

## Endpoint: `clasificar.php`

**Ruta:** `/clasificar`  
**Acceso:** Solo usuarios autenticados con sesión activa  
**Propósito:** Enrutar al usuario al módulo correcto según su departamento.

### Lógica de Enrutamiento

```php
$usarea = $userlogin['user_dept'];

if (empty($usarea) || $usarea === '0') → redirect('logout')
elseif ($inhab === '0')               → redirect('logout') + mensaje
elseif ($status === '0')              → redirect('logout') + mensaje
else                                  → redirect('./RC')
```

> Actualmente todos los usuarios activos con departamento válido son redirigidos a `RC/`. En versiones anteriores este archivo tenía lógica de enrutamiento a diferentes submódulos por departamento.

---

## Clases de Upload de Archivos (Módulo RC)

**Archivo:** [RC/includes/upload.php](../RC/includes/upload.php)

El módulo RC implementa clases de subida especializadas para diferentes tipos de documentos.

### Clase `Media`

Maneja imágenes y archivos multimedia.

- **Tipos aceptados:** `gif`, `jpg`, `jpeg`, `png`, `pdf`
- **Destinos:** `uploads/products/`, `uploads/users/`, `uploads/models/`

### Clase `Docs`

Maneja documentos PDF para almacenamiento documental.

- **Tipo aceptado:** `pdf`
- **Destino:** `uploads/docs/YYYY/MM/` — organizado automáticamente por año y mes

### Variantes por Módulo

Cada módulo con letras griegas tiene su propia clase de upload con nomenclatura específica:

| Módulo | Clase de upload | Archivo |
|---|---|---|
| Δ (Delta) | — | `Δ-upload-doc.php` |
| Θ (Theta) | `doc_Θ` | `Θ-upload.php` |
| Ψ (Psi) | `doc_Ψ` | `Ψ-upload.php` |
| Γ (Gamma) | `DocsΓ` | `Γ-upload-doc.php` |
| Π (Pi) | `Docs_Π` | `Π-upload-doc.php` |
| Ξ (Xi) | `Model_Ξ` | `Ξ-upload-mod.php` |
| Λ (Lambda) | `Arch` | `Λ-upload.php` |
| Σ (Sigma) | — | `Σ-upload-doc.php` |

Cada variante puede tener diferentes tipos MIME aceptados, límites de tamaño y rutas de destino según los requisitos del módulo.

---

## Notas de Integración

- El endpoint `upload.php` está diseñado para ser consumido por una **aplicación externa** (mencionada como "C#" en el código fuente).
- La API Key debe configurarse antes de desplegar: cambiar el valor de `API_KEY` en `upload.php` y mantenerlo en el cliente.
- Los archivos subidos **no se validan a nivel de contenido** (solo MIME y extensión); validaciones adicionales deben implementarse si los archivos son procesados posteriormente.
- El `record_id` puede ser provisto por el cliente para tener control sobre el directorio de destino. Si no se envía, se genera uno aleatorio. El ID es saneado con regex para evitar path traversal: `[^a-zA-Z0-9_\-]` se reemplaza con `_`.
