# Número y fecha de requisición en Pedidos (módulo Suministros)

## Contexto

Se necesita poder saber, para cada pedido, con qué número de requisición y en qué fecha se originó — para trazabilidad ante auditoría. Esto aplica a los dos caminos por los que hoy se crea un pedido:

1. **Manual**, vía `12-add_pedido_tabla_a.php` (Administración arma el pedido eligiendo productos).
2. **Carga masiva de stock inicial**, vía `12-cargar_stock_a.php` (Excel). Hoy esta carga solo toca `rc_sum_productos` y `rc_sum_stock` directamente, sin crear ningún pedido — se decide en este spec que también genere un pedido, para que exista una sola forma de responder "qué entró y con qué requisición" en todo el sistema.

## Alcance

- Dos columnas nuevas en `rc_sum_pedidos`: `ped_req_folio`, `ped_req_fecha`.
- `12-add_pedido_tabla_a.php` captura ambos campos en pantalla (etiquetas "Número de Requisición" / "Fecha de Requisición"), **opcionales**.
- `12-cargar_stock_a.php` **ya no** captura estos campos en pantalla — vienen como dos columnas más en el Excel (`ped_req_folio`, `ped_req_fecha`), **obligatorias en cada fila**. Al confirmar, las filas válidas se agrupan por combinación (folio, fecha) y se crea **un pedido por cada grupo distinto**, cada uno con estado Completo.
- `12-plantilla_stock_a.php` genera la plantilla con las 8 columnas (las 6 de siempre + las 2 nuevas).
- `12-view_pedido_a.php` muestra ambos campos si existen, sin distinguir si el pedido vino de captura manual o de una carga de Excel.

Fuera de alcance:
- `12-control_pedidos_a.php` (la tabla/listado) no cambia — no se agregan columnas ahí.
- No se crea un registro en `rc_sum_recepcion` para los pedidos generados por Excel — nacen directamente en estado Completo con `cant_sol = cant_rec` en cada línea, sin pasar por el flujo de recepción parcial (que sigue existiendo tal cual para pedidos normales).
- No se valida el número de requisición contra `rc_sum_requisicion` — es texto libre en ambos casos, no un vínculo a una requisición real del sistema.
- `12-add_pedido_a.php` (el formulario uno-por-uno, ya sin enlazar en la navegación) no se toca.
- No hay límite de cuántos pedidos distintos puede generar una sola carga de Excel — si el archivo trae 10 combinaciones distintas de requisición, se crean 10 pedidos.

## Modelo de datos

```sql
ALTER TABLE rc_sum_pedidos
  ADD COLUMN ped_req_folio VARCHAR(20) DEFAULT NULL AFTER ped_desc,
  ADD COLUMN ped_req_fecha DATE DEFAULT NULL AFTER ped_req_folio;
```

Se agrega a `12-install.php` con el mismo patrón de migración condicional que ya usa para `prod_clave`/`prod_precio` en `rc_sum_productos` (detecta si la columna existe antes de alterar, seguro de re-ejecutar).

## Funciones en `RC/includes/12-Sum.php`

- `sum_add_pedido($desc, $folio, $useradd, $req_folio = null, $req_fecha = null)` — se le agregan los dos parámetros nuevos al final (opcionales, con default `null`), para no romper ninguna llamada existente. `$req_folio` vacío se guarda `NULL`; `$req_fecha` vacío también.
- `sum_add_pedido_det_recibido($ped_id, $prod_id, $cantidad)` — función nueva, usada solo por la carga de Excel: inserta una fila en `rc_sum_pedidos_det` con `cant_sol = cant_rec = $cantidad` en el mismo INSERT (a diferencia de `sum_add_pedido_det()`, que deja `cant_rec` en 0 porque en el flujo normal la recepción llega después, por separado).

## `12-add_pedido_tabla_a.php`

En el panel "Datos del Pedido", junto a Descripción/Motivo, dos campos nuevos y opcionales:
- **Número de Requisición** — `<input type="text" maxlength="20">`.
- **Fecha de Requisición** — `<input type="date">`.

Al guardar: se leen de `$_POST`, se pasan a `sum_add_pedido(...)` como los dos parámetros nuevos. Ninguno es obligatorio — si se dejan vacíos, el pedido se guarda igual (confirmado: opcionales).

## `12-cargar_stock_a.php`

**Ya no hay campos de requisición en la pantalla de subida** — se quitan los dos que se habían agregado. En su lugar, el Excel trae dos columnas más al final:

| Columna | Obligatoria | Formato |
|---|---|---|
| `ped_req_folio` | Sí | Texto, máx. 20 caracteres |
| `ped_req_fecha` | Sí | Fecha (cualquier formato que Excel/PhpSpreadsheet entregue como texto; se parsea con `strtotime()` y se normaliza a `Y-m-d`) |

`$expected_headers` pasa a tener 8 elementos. Por fila, además de las validaciones que ya existen (nombre, precio, tipo, unidad, cantidad), se agregan:
- `ped_req_folio` vacío o mayor a 20 caracteres → error de fila.
- `ped_req_fecha` vacío o no interpretable por `strtotime()` → error de fila.

Las filas válidas ("nuevos" y "actualizar") guardan también `req_folio` y `req_fecha_normalizada` (formato `Y-m-d`) en cada registro que ya se arma para la vista previa. Las tablas de vista previa ganan dos columnas más ("Requisición", "Fecha") para mostrar esto fila por fila antes de confirmar.

### Cambios en `action=confirmar`

Reemplaza el bloque actual (que crea un solo pedido) por uno que agrupa y crea varios:

1. Combinar `$pendiente['nuevos']` + `$pendiente['actualizar']` en una sola lista, y agruparla por la clave `"{$req_folio}|{$req_fecha}"` (`array` de grupos, cada uno con sus filas).
2. Por cada grupo (cada combinación distinta de requisición/fecha):
   a. Generar un folio de pedido `PED-{año}-{consecutivo}` nuevo (el consecutivo se seguido incrementando en memoria dentro del mismo request, para que cada grupo tenga folio distinto sin volver a consultar la BD en cada iteración — solo la consulta `SELECT COUNT(id)` inicial, una vez, antes del loop de grupos).
   b. `sum_add_pedido('Carga de stock inicial vía Excel', $folio_pedido, $useradd, $req_folio_del_grupo, $req_fecha_del_grupo)`.
   c. Por cada fila del grupo: `sum_add_producto(...)` o `sum_update_producto(...)` (según corresponda, como ya hace hoy) → `sum_add_pedido_det_recibido($ped_id, $prod_id, $cantidad)` → `sum_update_stock_add($prod_id, $cantidad)`.
   d. `sum_update_pedido_estado($ped_id)` — deja ese pedido del grupo en estado Completo.
   e. `sum_log('rc_sum_pedidos', $ped_id, 'CREAR', "Folio: {$folio_pedido} (carga Excel, Req: {$req_folio_del_grupo})", $useradd)`.
3. Mensaje de éxito final lista todos los folios de pedido creados (ej. *"Carga completada: 2 pedidos creados (PED-2026-0010, PED-2026-0011). 12 productos nuevos, 3 actualizados en total."*).

## `12-view_pedido_a.php`

En el panel "Información del Pedido", junto a Folio/Estado/Fecha/Creado por, dos datos más (mostrando "—" si vienen vacíos):
- **Número de Requisición**: `$pedido['ped_req_folio']`.
- **Fecha de Requisición**: `$pedido['ped_req_fecha']` formateada con `read_dateofftime()` (mismo formato ya usado para fechas sin hora en el módulo, ej. `req_fecha_necesidad` de requisiciones).

Esta misma etiqueta ("Fecha de Requisición") se usa aquí incluso para pedidos que vinieron de una carga de Excel — el detalle del pedido no distingue de dónde vino, es la misma pantalla para ambos orígenes.

## Manejo de errores / validaciones

- En `12-add_pedido_tabla_a.php`, ambos campos son opcionales — no hay validación de formato más allá de `maxlength="20"` en el texto y el `type="date"` nativo del navegador para la fecha.
- En `12-cargar_stock_a.php`, ambos son obligatorios por fila: vacíos, o fecha no interpretable por `strtotime()`, marcan esa fila como error (no bloquea las demás filas del archivo, mismo comportamiento que los demás errores de fila ya existentes).
- Si la carga de Excel falla en `sum_add_pedido` (no debería, ya que `$db->query()` truena con `die()` ante cualquier error SQL real), el comportamiento es el mismo que ya existe hoy en el resto del módulo ante ese caso límite: no hay manejo especial adicional.
