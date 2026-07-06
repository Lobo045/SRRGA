# Alta de folios por rango para Formato Homologado (select=2)

## Contexto

En el módulo de Oficialía (`RC/10-*.php`) existe hoy el flujo de alta masiva de folios por rango, pero solo funciona para **Formato Único** (`select_type = 1`):

- **`RC/10-add_registry_range.php`**: formulario donde el usuario captura un rango de folios (inicio/fin) más los datos comunes (tipo de formato, banco, referencia, fechas). Al enviar, redirige con esos datos como querystring a...
- **`RC/10-bulk_registry_range.php`**: pinta una tabla editable con cada folio del rango (uno por fila), precargada con los datos comunes del paso anterior pero editable fila por fila, y guarda todo por AJAX en bloques de 10 (`action=bulk_save`).

Para **Formato Homologado** (`select_type = 2`) ya existen flujos análogos que sirven de referencia:
- `RC/10-add_registry.php` (alta de un solo folio, rama `select_type === '2'`): usa el catálogo `get_name_doc()` para el dropdown "Tipo de Registro", con campos Folio Sistema, Folio Único (NAC), Institución Bancaria, Referencia, Fecha de Depósito.
- `RC/10-doc_add_many.php` (edición de folios ya asignados, rama `select_type === '2'`): tabla con columnas Folio, Fecha de Registro, Folio Sistema, Folio Único (NAC), Tipo de Registro (`get_name_doc()`), Precio, Banca, Referencia, Fecha de Transferencia. El precio se calcula con `lookup_precio_homo($item_id, $date)` contra la tabla `price`.

Falta que **el flujo de alta por rango** (`add_registry_range` + `bulk_registry_range`) soporte también `select_type = 2`.

## Alcance

Agregar la rama `select_type === '2'` a `RC/10-add_registry_range.php` y `RC/10-bulk_registry_range.php`, reutilizando el catálogo y el cálculo de precio que ya usan `10-add_registry.php` y `10-doc_add_many.php`. No se modifica el esquema de base de datos ni las funciones en `RC/includes/10-Alma.php`.

## Cambios por archivo

### `RC/10-add_registry_range.php`

1. **Fix de navegación** (bug existente): en el bloque `IS_NULL($select_type)`, los botones "Formato Unico" / "Formato Homologado" enlazan a `10-add_registry?select=1` / `?select=2` (la página de alta individual) en lugar de a esta misma página. Se corrige para que apunten a `10-add_registry_range?select=1` / `?select=2`.

2. **Nuevo bloque `<?php if($select_type === '2'): ?>`**, formulario con (orden y campos confirmados por el usuario — deben calcar las columnas de la tabla de `10-bulk_registry_range.php`):
   - Fecha de Registro (`data-16`)
   - Folio Sistema (`data-2`)
   - Folio Único NAC — para nacimiento EXENTO (`data-3`)
   - Tipo de Formato (`data-23`): `<select>` poblado con `get_name_doc()` (usando el `id` real de cada fila como value, no un índice de loop — corrige el off-by-one que tiene `10-add_registry.php`), no con `$formatoUnico`.
   - No. de folio (inicio) / (final) (`data-1` / `data-12`)
   - Banca (`data-4`)
   - Referencia Bancaria (`data-5`)
   - Fecha de Transferencia (`data-6`)

   Todos estos valores (salvo el rango de folios) son solo el *default* que se precarga en cada fila de la tabla siguiente; siguen siendo editables fila por fila ahí. El submit postea a sí misma (`10-add_registry_range?select=2`) igual que hace select=1 hoy.

3. **Handler POST (`isset($_POST['10-add_registry_range'])`)**: es compartido entre select=1 y select=2. Se mantiene igual (validación de folios no-aceptados, cálculo de `$total`, redirect a `10-bulk_registry_range` con querystring), excepto:
   - La línea `$precio = $formatoUnicoPrecio[$data_23];` se condiciona a `select_type == '1'` (para select=2, `$data_23` es un id del catálogo homologado, no un índice de `$formatoUnicoPrecio`, y ese valor de `$precio` ya no se usa en ningún lado — es código muerto que hoy generaría un notice de índice inválido).

### `RC/10-bulk_registry_range.php`

1. **Título de la tabla**: condicionado a `$select_type` — "Folios de Formato Unico" (select=1, texto actual) vs. "Folios de Formato Homologado" (select=2), igual que ya hace `10-doc_add_many.php`.

2. **`$formatoHomologado = get_name_doc();`** agregado junto a las variables existentes (`$unic_format`, `$formatoUnicoPrecio`).

3. **Columnas de la tabla**, condicionadas a `$select_type`:
   - select=1: sin cambios (Folio, Fecha de Registro, Tipo de Formato, Banca, Referencia Bancaria, Fecha de Transferencia).
   - select=2 (columnas, en este orden — igual a `10-doc_add_many.php`): Numero de Folio, Fecha de Registro, **Folio Sistema** (editable, precargado con `$data_2`), **Folio Único NAC — para nacimiento EXENTO** (editable, precargado con `$data_3`), Tipo de Formato (`<select>` con `get_name_doc()`, precargado con el valor de `$data_23` recibido por querystring pero editable por fila), **Precio** (editable — ver abajo), Banca, Referencia Bancaria, Fecha de Transferencia.
   - En ambos casos, Banca/Referencia/Fecha de Depósito/Fecha de Registro se precargan con los valores del formulario inicial (`$data_4`, `$data_5`, `$data_6`, `$data_16`) igual que hoy; en select=2 también Folio Sistema/Folio Único se precargan con `$data_2`/`$data_3`.
   - **Columna Precio (select=2)**: es visible y **editable** (celda `contenteditable`, corrección pedida por el usuario tras la primera versión de este spec — inicialmente se había planteado de solo lectura). Combina auto-cálculo con edición manual:
     - Al renderizar la página, cada fila nueva se precarga con el precio calculado para el Tipo de Formato + Fecha de Registro por defecto (calculado una sola vez en servidor con `lookup_precio_homo`, no por fila, para no disparar cientos de consultas en rangos grandes).
     - Cada vez que el usuario cambia "Tipo de Formato" o "Fecha de Registro" de una fila puntual, un endpoint AJAX ligero (`action=calc_precio`, recibe `registro` + `date_reg`, corre `lookup_precio_homo` y devuelve JSON) recalcula y sobreescribe el precio de esa fila.
     - El usuario puede, después, editar el precio de cualquier fila a mano; esa edición manual se conserva (no se vuelve a sobreescribir a menos que el usuario cambie de nuevo el Tipo o la Fecha de esa fila).
     - Al guardar (`bulk_save`), si la celda trae un valor numérico se guarda tal cual (se respeta la edición manual); si viene vacía, el servidor calcula el precio de la misma forma que la vista previa — nunca se guarda un precio "no confiable": siempre es el valor de la celda o un cálculo server-side, nunca un valor arbitrario sin validar (se exige `is_numeric`).
   - select=1 no tiene columna Precio (sin cambio respecto a hoy: se calcula únicamente al guardar, con `$precio_map` fijo, sin vista previa).

4. **AJAX `bulk_save`**: el cálculo de `$precio` por fila:
   - Si la fila trae un `precio` no vacío y numérico (el usuario lo editó a mano en la celda) → se usa ese valor tal cual, sin importar `select_type`.
   - Si no, y `select_type == 1`: sin cambios (`$precio_map = [1 => 70, 2 => 0, 3 => 70]`).
   - Si no, y `select_type == 2`:
     - si `$registro_int == 22` (id de "CANCELADO" en `name_doc`) → `$precio = NULL`.
     - si no → `$precio = lookup_precio_homo($registro_int, $date_reg)`. Si la consulta no devuelve fila (sin precio vigente para ese tipo/fecha en la tabla `price`), `$precio` se guarda como `NULL` (la columna ya acepta `NULL`, igual que en el caso Cancelado) en lugar de dejar la variable indefinida.
   - El resto del handler (INSERT/UPDATE con `fo_homo, select_type, lugar, date_reg, registro, precio, banca, Ref_Banca, date_dept, fo_sis, fo_uni`, descuento de `restantes` por `format_key` según el rango correspondiente) ya es genérico por `select_type` y no cambia.

5. El resto de la lógica de la página (validación de rangos aceptados/pendientes vía `format_key`/`rc_format_delivery`, agrupamiento en `$folios_grupos`, chunking de 10 en 10 al guardar, mensajes de "folios pendientes de aceptar") ya es genérica por `$select_type` y no requiere cambios.

## Fuera de alcance

- `RC/10-add_registry_range2.php` (prototipo suelto, sin trackear en git, incompleto): no se toca ni se borra.
- No se agregan pruebas automatizadas (el proyecto no tiene suite de tests para este módulo). La verificación es manual: `php -l` sobre los archivos modificados y, si es posible, una prueba end-to-end en navegador con datos de prueba de `format_key`/`rc_format_delivery` para `select_type = 2`.

## Riesgos / consideraciones

- El handler POST de `10-add_registry_range.php` es compartido entre select=1 y select=2; hay que revisar con cuidado que el condicional agregado no rompa el flujo existente de select=1.
