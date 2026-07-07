# Carga de Stock Inicial vía Excel (módulo Suministros)

## Contexto

Administración necesita registrar de una sola vez el stock que Almacén ya tiene físicamente, sin capturarlo producto por producto en `12-cat_producto_a.php` y luego recibirlo pedido por pedido. Se agrega una página de carga masiva vía Excel que crea/actualiza productos en el catálogo (`rc_sum_productos`) y registra su cantidad inicial en `rc_sum_stock`, reutilizando funciones ya existentes.

## Alcance

- Página de subida de Excel con **vista previa antes de guardar** (nuevos / actualizados / con error), y un paso de confirmación explícito.
- Emparejamiento de productos existentes por `prod_clave`: si coincide, se actualiza el producto y se **suma** la cantidad del Excel al stock que ya tenía; si no coincide (o la fila no trae clave), se crea un producto nuevo.
- Página separada para descargar una plantilla `.xlsx` en blanco (solo encabezados) con el formato esperado.

Fuera de alcance:
- No hay de-duplicación de claves repetidas *dentro del mismo archivo*: si una clave nueva aparece dos veces en el mismo Excel, se crean dos productos separados.
- No se valida que la clave tenga un formato específico más allá del límite de 14 caracteres que ya impone la columna `prod_clave` en `rc_sum_productos`.
- No se modifica el menú lateral dinámico — la navegación se resuelve con un botón nuevo en `12-cat_producto_a.php`, como en el resto del módulo.

## Formato del Excel

Fila 1 = encabezados exactos (no sensible a mayúsculas, se compara con `strtolower(trim(...))`), fila 2 en adelante = datos:

| Columna | Obligatoria | Formato |
|---|---|---|
| `prod_nombre` | Sí | Texto, máx. 150 caracteres |
| `prod_clave` | No | Texto, máx. 14 caracteres |
| `prod_precio` | Sí | Numérico, ≥ 0 |
| `prod_tipo` | Sí | Texto: "Papelería", "Limpieza" o "Consumible/Otro" |
| `prod_unidad` | Sí | Texto libre (ej. pieza, caja, paquete, litro, millar, etc. — mismo campo libre que ya acepta `rc_sum_productos.prod_unidad`) |
| `cantidad` | Sí | Entero ≥ 0 (0 es válido: significa "está en catálogo pero sin existencia actual") |

Si la fila 1 no coincide con estos encabezados (en el mismo orden), se rechaza el archivo completo antes de procesar cualquier fila, con un mensaje indicando qué encabezado se esperaba.

## Páginas nuevas

### `RC/12-plantilla_stock_a.php`
- Acceso: mismo chequeo de departamento que el resto de páginas de Administración (`$secure_dep !== '8' && $secure_dep !== '1'` → bloquea).
- Sin HTML propio: genera un `.xlsx` con `PhpOffice\PhpSpreadsheet\Spreadsheet`, una sola fila (`fromArray(['prod_nombre','prod_clave','prod_precio','prod_tipo','prod_unidad','cantidad'], NULL, 'A1')`), sin filas de datos, y lo transmite con `Content-Disposition: attachment` — mismo patrón exacto que el ya usado en `RC/export_excel.php` (que ya usa esta librería y esta forma de responder).

### `RC/12-cargar_stock_a.php`
- Acceso: igual que arriba.
- Flujo en tres estados controlados por `action` en `$_POST`, dentro de un mismo archivo (como ya se hizo en `12-mis_requisiciones.php` / `12-control_requisiciones_a.php` con `id` en `$_GET`):

**1. Formulario inicial (sin POST):**
  - Botón "Descargar Plantilla" → `12-plantilla_stock_a.php`.
  - Instrucciones en texto/tabla con las columnas esperadas (la misma tabla de arriba).
  - `<input type="file" name="excel_file" accept=".xlsx,.xls,.csv" required>` dentro de un `<form enctype="multipart/form-data">` con botón "Subir y Revisar" (`action=preview`).

**2. `action=preview` (POST, con archivo):**
  - Carga el archivo con `PhpOffice\PhpSpreadsheet\IOFactory::load($_FILES['excel_file']['tmp_name'])` (patrón ya usado en `RC/10-bulk_registry_excel.php`), `$sheet->toArray()`.
  - Valida encabezados de la fila 1 contra el formato esperado; si no coinciden, mensaje de error y regresa al formulario sin guardar nada.
  - Por cada fila de datos: valida tipo/formato de cada columna (ver tabla) y busca coincidencia por `prod_clave` (nueva función `sum_find_producto_by_clave($clave)`) para clasificarla en uno de tres grupos:
    - **Nuevos**: fila válida, sin coincidencia de clave.
    - **Actualizar**: fila válida, coincide con un producto activo existente.
    - **Errores**: fila con al menos un dato inválido — se guarda el número de fila y el motivo (ej. "Fila 5: tipo 'Papeleria' no reconocido", "Fila 8: precio no numérico").
  - El resultado clasificado (arrays de "nuevos", "actualizar", "errores") se guarda en `$_SESSION['stock_import_preview']` — no se toca la base de datos todavía.
  - Se muestra una tabla con las tres secciones (conteo y detalle de cada una) y dos botones: "Confirmar Carga" (`action=confirmar`) y "Cancelar" (limpia la sesión y regresa al formulario inicial).

**3. `action=confirmar` (POST, sin archivo):**
  - Lee `$_SESSION['stock_import_preview']`; si no existe (sesión expirada o se llegó aquí sin pasar por preview), mensaje de error y redirect al formulario inicial.
  - Por cada fila de "Nuevos": `sum_add_producto($nombre, $clave, $precio, '', $tipo, $unidad, $useradd)` (función ya existente; se deja `prod_desc` vacío ya que el Excel no lo trae) → con el `id` resultante, `sum_update_stock_add($id, $cantidad)` (función ya existente, sí acumula sobre lo que hubiera).
  - Por cada fila de "Actualizar": `sum_update_producto($id_existente, $nombre, $clave, $precio, $desc_actual, $tipo, $unidad, $useradd)` (función ya existente; conserva la descripción que ya tenía el producto, ya que el Excel no la trae) → `sum_update_stock_add($id_existente, $cantidad)`.
  - Un solo registro de log resumen: `sum_log('rc_sum_productos', 0, 'CARGA_MASIVA_STOCK', "{$n_nuevos} nuevos, {$n_actualizados} actualizados", $useradd)`.
  - Limpia `$_SESSION['stock_import_preview']`, mensaje de éxito con los conteos, `redirect('12-cat_producto_a')`.

## Función nueva (`RC/includes/12-Sum.php`)

- `sum_find_producto_by_clave($clave)` → `SELECT * FROM rc_sum_productos WHERE prod_clave = '{escaped}' AND active='1' LIMIT 1`, retorna la fila o `null`. Si `$clave` viene vacía, retorna `null` directamente sin consultar (una clave vacía nunca hace match, siempre es "nuevo").

## Navegación
`RC/12-cat_producto_a.php`: botón nuevo "Cargar Stock Inicial" → `12-cargar_stock_a.php`, en el panel de Botones existente.

## Manejo de errores / validaciones
- Archivo sin extensión soportada, vacío, o que `IOFactory::load()` no pueda abrir → mensaje de error, regresa al formulario, nada se guarda.
- Encabezados de la fila 1 no coinciden con lo esperado → mismo tratamiento, se rechaza antes de leer ninguna fila de datos.
- Fila con `prod_tipo` que no coincide (después de `trim`/lower) con "papelería", "limpieza" o "consumible/otro" → esa fila se marca como error, no bloquea las demás.
- `prod_precio` o `cantidad` no numéricos, o `cantidad` negativa → error de fila, no bloquea las demás.
- `prod_nombre` vacío → error de fila (es el único campo sin el cual no tiene sentido crear ni actualizar nada), no bloquea las demás.
- Si las 100% de las filas tienen error (cero nuevos y cero actualizables), el botón "Confirmar Carga" no aparece — solo "Cancelar".
