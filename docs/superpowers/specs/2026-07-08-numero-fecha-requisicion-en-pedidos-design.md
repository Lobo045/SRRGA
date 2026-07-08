# Número y fecha de requisición en Pedidos (módulo Suministros)

## Contexto

Se necesita poder saber, para cada pedido, con qué número de requisición y en qué fecha se originó — para trazabilidad ante auditoría. Esto aplica a los dos caminos por los que hoy se crea un pedido:

1. **Manual**, vía `12-add_pedido_tabla_a.php` (Administración arma el pedido eligiendo productos).
2. **Carga masiva de stock inicial**, vía `12-cargar_stock_a.php` (Excel). Hoy esta carga solo toca `rc_sum_productos` y `rc_sum_stock` directamente, sin crear ningún pedido — se decide en este spec que también genere un pedido, para que exista una sola forma de responder "qué entró y con qué requisición" en todo el sistema.

## Alcance

- Dos columnas nuevas en `rc_sum_pedidos`: `ped_req_folio`, `ped_req_fecha`. Ambas opcionales.
- `12-add_pedido_tabla_a.php` captura ambos campos (etiquetas "Número de Requisición" / "Fecha de Requisición").
- `12-cargar_stock_a.php` captura los mismos dos campos (mismas columnas de BD, etiquetas "Número de Requisición" / "Fecha de Entrega") y, al confirmar, crea un pedido con estado Completo además de lo que ya hace (crear/actualizar productos, sumar stock).
- `12-view_pedido_a.php` muestra ambos campos si existen.

Fuera de alcance:
- `12-control_pedidos_a.php` (la tabla/listado) no cambia — no se agregan columnas ahí, según lo decidido.
- No se crea un registro en `rc_sum_recepcion` para la carga vía Excel — el pedido nace directamente en estado Completo con `cant_sol = cant_rec` en cada línea, sin pasar por el flujo de recepción parcial (que sigue existiendo tal cual para pedidos normales).
- No se valida el número de requisición contra `rc_sum_requisicion` — es texto libre en ambos casos (ya se decidió así), no un vínculo a una requisición real del sistema.
- `12-add_pedido_a.php` (el formulario uno-por-uno, ya sin enlazar en la navegación) no se toca.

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

En el formulario de subida (paso inicial, antes del `<input type="file">`), dos campos nuevos y opcionales:
- **Número de Requisición** — mismo input que en Pedidos.
- **Fecha de Entrega** — `<input type="date">` (mismo dato que `ped_req_fecha`, solo cambia la etiqueta visible porque en este contexto el stock ya llegó físicamente).

Ambos valores viajan en el formulario de "Subir" hacia la vista previa (junto con el archivo) y se guardan en `$_SESSION['stock_import_preview']` igual que ya se guardan `nuevos`/`actualizar`/`errores`, para que sobrevivan hasta el paso de "Confirmar".

### Cambios en `action=confirmar`

Reemplaza el bloque actual (que solo llama `sum_add_producto`/`sum_update_producto` + `sum_update_stock_add` en un loop) por:

1. Generar folio `PED-{año}-{consecutivo}`, igual mecanismo que `12-add_pedido_tabla_a.php` (`SELECT COUNT(id) FROM rc_sum_pedidos WHERE YEAR(first_mov)='{año}'`).
2. `sum_add_pedido($desc, $folio, $useradd, $req_folio, $req_fecha)` — `$desc` se genera automático, ej. `"Carga de stock inicial vía Excel"` (no se agrega un campo de descripción nuevo en esta página, para no duplicar los dos campos ya aprobados).
3. Por cada fila de "Nuevos": `sum_add_producto(...)` (como ya hace) → con el `prod_id` resultante, `sum_add_pedido_det_recibido($ped_id, $prod_id, $cantidad)` (nuevo, en vez de nada) → `sum_update_stock_add($prod_id, $cantidad)` (como ya hace).
4. Por cada fila de "Actualizar": `sum_update_producto(...)` (como ya hace) → `sum_add_pedido_det_recibido($ped_id, $prod_id, $cantidad)` (nuevo) → `sum_update_stock_add($prod_id, $cantidad)` (como ya hace).
5. `sum_update_pedido_estado($ped_id)` (función ya existente) — al tener `cant_sol = cant_rec` en todas las líneas, calcula y deja el pedido en estado Completo automáticamente, sin lógica nueva.
6. `sum_log('rc_sum_pedidos', $ped_id, 'CREAR', "Folio: {$folio} (carga Excel)", $useradd)` — reemplaza el log genérico `CARGA_MASIVA_STOCK` que existe hoy, para que quede registrado como la creación de un pedido (consistente con cómo se loguea un pedido normal) en vez de un evento aparte.
7. Mensaje de éxito actualizado para mencionar el folio del pedido creado, además de los conteos de nuevos/actualizados.

## `12-view_pedido_a.php`

En el panel "Información del Pedido", junto a Folio/Estado/Fecha/Creado por, dos datos más (mostrando "—" si vienen vacíos):
- **Número de Requisición**: `$pedido['ped_req_folio']`.
- **Fecha de Requisición**: `$pedido['ped_req_fecha']` formateada con `read_dateofftime()` (mismo formato ya usado para fechas sin hora en el módulo, ej. `req_fecha_necesidad` de requisiciones).

Esta misma etiqueta ("Fecha de Requisición") se usa aquí incluso para pedidos que vinieron de una carga de Excel — el detalle del pedido no distingue de dónde vino, es la misma pantalla para ambos orígenes.

## Manejo de errores / validaciones

- Ambos campos, en ambas páginas, son opcionales — no hay validación de formato más allá de `maxlength="20"` en el texto y el `type="date"` nativo del navegador para la fecha.
- Si la carga de Excel falla en `sum_add_pedido` (no debería, ya que `$db->query()` truena con `die()` ante cualquier error SQL real), el comportamiento es el mismo que ya existe hoy en el resto del módulo ante ese caso límite: no hay manejo especial adicional.
