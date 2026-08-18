# Alta masiva de folios vía Excel (Formato Único y Homologado)

## Contexto

Hoy la única forma de dar de alta varios folios de golpe es `RC/10-add_registry_range.php` → `RC/10-bulk_registry_range.php`: un formulario de rango (inicio/fin + datos comunes) que redirige a una tabla editable en el navegador, uno por fila, guardada por AJAX en bloques de 10 (`action=bulk_save`). Esa página ya soporta Único y Homologado (ver `docs/superpowers/specs/2026-07-06-registro-rango-homologado-design.md`) y ya resuelve, dentro de `action=bulk_save`:

- Transacción (`START TRANSACTION` / `COMMIT`).
- Detección de duplicados en un solo query (`SELECT fo_homo FROM formato_almacen WHERE ... fo_homo IN (...)`) y `INSERT ... ON DUPLICATE KEY UPDATE` (hoy sobrescribe en silencio, sin avisar).
- Cálculo de precio: usa el valor de la celda si el usuario lo capturó a mano; si no, tarifa fija para Único o `lookup_precio_homo($registro, $date_reg)` para Homologado.
- Descuento de `format_key.restantes` (con piso en 0), sólo para folios genuinamente nuevos, sumando sobre **todas** las remesas con `process = 1` de ese lugar/formato (no está amarrado a una sola remesa por llamada).

Lo que falta es una vía para capturar esos mismos datos en Excel (fuera de línea, en lote) en vez de tecleando fila por fila en el navegador. Esta spec agrega esa vía como página independiente, reutilizando el endpoint de guardado ya existente sin modificarlo.

## Alcance

- Página nueva de plantilla: descarga un `.xlsx` en blanco con la cabecera correcta según Formato (Único/Homologado) y Mes/Año elegidos.
- Página nueva de carga: sube el Excel lleno, lo valida, clasifica cada fila, y guía al usuario **fila por fila** (sólo las filas con algún problema) para que decida o reconozca cada caso antes de una confirmación final que dispara el guardado real.
- El guardado real se hace llamando al `action=bulk_save` que ya existe en `RC/10-bulk_registry_range.php` (vía `fetch`, en bloques de 10, igual que ya hace esa página) — **no se modifica ese archivo**.
- Fuera de alcance: soporte CSV (sólo `.xlsx`, confirmado con el usuario — un CSV no permite "firmar" el archivo con una celda de control); de-duplicar filas repetidas dentro del mismo Excel más allá de lo que ya hace `bulk_save` (si el mismo folio aparece dos veces en el archivo, gana la última fila, igual que ya pasa hoy al reenviar); Anotaciones Marginales (`select_type = 3`) — sólo Único y Homologado, como pidió el usuario.

## Formato del Excel

**Fila 1** — celda `A1`: firma de control, texto exacto `"{Formato} {MM}-{AAAA}"` (ej. `"Homologado 01-2026"`, `"Unico 07-2026"`). Se genera automático en la plantilla y se valida al subir contra el Formato/Mes/Año que el usuario declaró en el formulario de subida — si no coincide, se rechaza el archivo completo sin leer ninguna fila de datos.

**Fila 2** — encabezados exactos (se comparan con `strtolower(trim(...))`, igual que la carga de stock de Suministros):

| Columna | Único | Homologado | Formato esperado |
|---|:-:|:-:|---|
| `No. Folio` | Sí | Sí | Entero |
| `Fecha de Registro` | Sí | Sí | Fecha (`DD/MM/AAAA`) — puede variar por fila, pero el mes/año debe coincidir con el declarado en la firma |
| `Tipo de Registro` | Sí | Sí | Único: uno de `$formatoUnico` (Pagado/Cancelado/Exento); Homologado: uno de `get_name_doc()` |
| `Institución Bancaria` | Sí | Sí | Texto libre |
| `Referencia de Depósito` | Sí | Sí | Texto libre |
| `Fecha de Depósito` | Sí | Sí | Fecha (`DD/MM/AAAA`) |
| `Folio Sistema` | No | Sí | Texto libre |
| `Folio Formato Único (NAC)` | No | Sí | Texto libre |

No hay columna de precio — se calcula automático al guardar, exactamente igual que hoy hace `bulk_save`.

**Fila 3 en adelante** — datos, una fila por folio.

## Páginas nuevas

### `RC/10-plantilla_registro_excel.php`
- Recibe `select_type` y `mes`/`anio` por querystring.
- Sin HTML propio: arma el `.xlsx` con `PhpOffice\PhpSpreadsheet\Spreadsheet` (mismo patrón que las plantillas de Suministros y que los reportes de `includes/export/`), fila 1 = firma, fila 2 = encabezados según `select_type`, sin filas de datos, `Content-Disposition: attachment`.
- Mismo control de acceso que `10-add_registry_range.php` (usuario autenticado, `current_user()['pla_us']` determina el lugar — sin gate adicional de nivel/departamento, igual que las páginas de alta de folios existentes).

### `RC/10-add_registry_bulk_excel.php`
Un solo archivo, tres estados controlados por `action` en `$_POST`/`$_GET` (mismo patrón que `12-cargar_stock_a.php`):

**1. Formulario inicial (sin POST):**
- Selecciona Formato (Único/Homologado) + Mes/Año.
- Botón "Descargar Plantilla" → `10-plantilla_registro_excel.php` con esos mismos valores.
- `<input type="file" accept=".xlsx" required>` + botón "Subir y Revisar" (`action=validar`).

**2. `action=validar` (POST, con archivo) — clasificación de filas:**
- Carga el archivo con `PhpOffice\PhpSpreadsheet\IOFactory::load(...)`, valida la firma de `A1` contra Formato+Mes/Año declarados y los encabezados de la fila 2; si algo no coincide, error y regresa al formulario sin guardar nada.
- Trae en **dos consultas en lote** (no una por fila):
  - Remesas aceptadas: `SELECT fk.id, fd.ra1_entr, fd.ra2_entr, fk.process FROM format_key fk JOIN rc_format_delivery fd ON fd.id = fk.id_fo_pro WHERE fk.pla_ent = {place} AND fk.select_type = {select_type}` (todas, sin filtrar por `process` todavía — se necesita distinguir "fuera de cualquier remesa" de "remesa con process=0").
  - Folios ya existentes: `SELECT * FROM formato_almacen WHERE lugar = {place} AND select_type = {select_type} AND fo_homo IN ({lista de fo_homo del Excel})`.
- Clasifica cada fila de datos, en este orden de precedencia (una sola categoría por fila, la primera que aplique):
  1. **Vacía** — la celda `No. Folio` está en blanco (fila saltada o al final de la hoja). El resto de las columnas, salvo `No. Folio` y `Fecha de Registro`, siempre son opcionales — igual que hoy tolera `bulk_save` (`banca`/`Ref_Banca`/etc. vacíos se guardan como cadena vacía, sin error) — así que una fila con folio y fecha pero, por ejemplo, sin banco, **no** cae en esta categoría.
  2. **Fuera de remesa** — el folio no cae en ningún rango de `rc_format_delivery` de ese lugar/formato.
  3. **Remesa no aceptada** — el folio cae en un rango cuyo `format_key.process = 0`.
  4. **Fecha inválida** — `Fecha de Registro` no tiene formato de fecha válido, o su mes/año no coincide con el declarado en la firma del archivo.
  5. **Conflicto** — el folio ya existe en `formato_almacen` y al menos uno de estos campos difiere del Excel: `date_reg, registro, banca, Ref_Banca, date_dept` (y `fo_sis, fo_uni` en Homologado).
  6. **Limpia** — folio nuevo, remesa aceptada, todo válido.
- El resultado completo (arreglo de filas con su categoría y, para conflictos, los valores viejo/nuevo lado a lado) se manda al HTML como JSON embebido (`<script>const filas = <?php echo json_encode($filas); ?>;</script>`) — no se usa `$_SESSION`, todo el flujo restante vive en el navegador hasta el guardado final.

**3. Asistente y confirmación (JavaScript, sin recargar la página):**
- Filtra `filas` a sólo las que NO son "Limpia" y las recorre **una por una** con botones Anterior/Siguiente:
  - *Conflicto*: muestra valores actuales vs. Excel lado a lado, radio "Conservar actual" / "Usar del Excel" (obligatorio elegir antes de Siguiente).
  - *Vacía / Fuera de remesa / Fecha inválida*: mensaje fijo (ver tabla de mensajes abajo) + botón "Entendido, continuar" (no hay elección, sólo reconocer).
  - *Remesa no aceptada*: mensaje "Esta remesa aún no ha sido aceptada, acéptala primero en Control de Recepción" + "Entendido, continuar".
- Al terminar el recorrido (o si no había ninguna fila con problema), muestra la **pantalla de confirmación final**: "Se registrarán **N** folios nuevos, se resolvieron **C** conflictos ({X} conservando el actual, {Y} usando el del Excel), se omitieron **O** folios ({vacías}, {fuera de remesa}, {remesa no aceptada}, {fecha inválida})" + botón "Confirmar y Guardar".
- "Confirmar y Guardar" arma el arreglo final de filas a guardar (limpias + conflictos resueltos como "Usar del Excel"; los conflictos resueltos como "Conservar actual" y todo lo omitido se excluyen del payload) y lo manda en bloques de 10 por `fetch` a `10-bulk_registry_range.php?select_type={X}&action=bulk_save` — mismo endpoint, mismo formato de `rows` que ya consume hoy, sin tocar ese archivo.
- Mensaje de éxito con los conteos reales devueltos por cada bloque, `redirect('10-control_reception_neo?select_type={X}')`.

### Mensajes de error por categoría (asistente)
| Categoría | Mensaje |
|---|---|
| Vacía | "La fila del folio **{fo_homo}** está vacía." |
| Fuera de remesa | "Su folio **{fo_homo}** no pertenece a una de sus remesas." |
| Remesa no aceptada | "Esta remesa aún no ha sido aceptada, acéptala primero en Control de Recepción." |
| Fecha inválida (formato) | "La fecha del folio **{fo_homo}** no tiene un formato válido (se esperaba DD/MM/AAAA)." |
| Fecha inválida (mes distinto) | "El folio **{fo_homo}** trae fecha de {mes real}, pero este archivo es de {mes declarado}." |

## Navegación
`RC/10-control_reception_neo.php`: botón nuevo "Alta Masiva por Excel" junto al botón existente que lleva a `10-add_registry_range.php`.

## Manejo de errores / validaciones
- Archivo sin extensión `.xlsx`, vacío, o que `IOFactory::load()` no pueda abrir → error, regresa al formulario, nada se guarda.
- Firma de `A1` no coincide con Formato/Mes/Año declarados → mismo tratamiento.
- Encabezados de la fila 2 no coinciden (orden o nombre) → mismo tratamiento, se rechaza antes de leer datos.
- Si el 100% de las filas caen en alguna categoría distinta de "Limpia"/"Conflicto resuelto a favor del Excel", el botón final sigue apareciendo pero mostrará "0 folios nuevos" — no se bloquea, es válido subir un archivo que sólo sirva para detectar problemas.
- El guardado final hereda toda la seguridad ya existente en `bulk_save` (transacción, `ya_existian` para no descontar restantes dos veces en un reintento, piso de 0 en `restantes`) sin cambios.

## Fuera de alcance
- No se modifica `RC/10-bulk_registry_range.php` en absoluto.
- No se agrega soporte CSV.
- No se agrega `select_type = 3` (Anotaciones Marginales).
- No se persiste un historial/auditoría de qué usuario subió qué archivo más allá de lo que ya registra `formato_almacen`/`format_key` (mismo nivel de trazabilidad que la captura manual actual).
- No hay pruebas automatizadas (el proyecto no tiene suite para este módulo). Verificación manual: `php -l` sobre los archivos nuevos y prueba end-to-end en navegador con una remesa de prueba (`process=1` y `process=0`) para cada `select_type`.

## Riesgos / consideraciones
- El asistente uno-por-uno es intencionalmente tedioso (decisión explícita del usuario: quiere que los errores sean "notables", no quiere una tabla resumen donde algo se pase por alto) — para archivos con muchas filas problemáticas, la revisión puede tomar tiempo; no se agrega un atajo tipo "aplicar a todos" porque contradice ese requisito.
- La clasificación de "fuera de remesa" vs. "remesa no aceptada" depende de tener, en memoria, **todos** los rangos (`ra1_entr`/`ra2_entr`) del lugar/formato, no sólo los `process=1` — si un lugar tiene muchas remesas históricas esto sigue siendo una sola consulta (no N+1), igual que el patrón ya usado en `RC/includes/10-Alma.php`.
- Igual que en la carga de stock de Suministros, si el usuario cierra la pestaña entre "validar" y "confirmar y guardar" no se pierde nada en la base de datos (nada se escribe hasta el paso final) — pero si la sesión de PHP expira a medio asistente, el `fetch` final a `bulk_save` fallará por sesión inválida igual que fallaría hoy en `10-bulk_registry_range.php`; no se agrega manejo especial para eso.
