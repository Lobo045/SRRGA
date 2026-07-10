# Cajas cerradas vs. piezas sueltas en Stock (módulo Suministros)

## Contexto

Algunos productos (plumas, papel, etc.) se piden a proveedor por caja pero Almacén los entrega a los lugares por pieza suelta. Hoy `rc_sum_stock.cantidad` es un solo contador sin unidad real — no hay forma de saber si "10" significa 10 cajas o 10 piezas, y no hay conversión entre lo que se pide y lo que se reparte.

## Alcance

- Marcar productos como "doble unidad" (se compran por caja, se reparten por pieza) con un factor de conversión configurable.
- Stock de esos productos se guarda como dos contadores: cajas cerradas y piezas sueltas.
- Recepción de pedidos (manual o vía carga de Excel con requisición) llena cajas cerradas.
- Acción manual "Abrir caja" en Control de Stock para pasar 1 caja cerrada a N piezas sueltas.
- Distribución a lugares sigue funcionando igual, siempre contra piezas sueltas.
- Carga de Stock Inicial (`12-cargar_stock_a.php`) soporta capturar cajas cerradas y piezas sueltas por separado.
- Migración manual de stock existente al activar doble-unidad en un producto que ya tenía inventario.

Fuera de alcance:
- No se toca la lógica de Requisiciones de lugares (`rc_sum_requisicion_det`), solo Pedidos/Stock/Distribución.
- El factor de conversión (piezas por caja) no se puede definir por Excel para productos nuevos — solo se configura en el catálogo (`12-cat_producto_a.php` / `12-edit_product.php`). La carga de Excel solo puede sumar cajas/piezas a productos que **ya** están marcados como doble-unidad.
- No hay reconversión automática de cajas a piezas al distribuir (ver decisión ya tomada: "Abrir caja" es una acción manual explícita, no automática).

## Modelo de datos

**`rc_sum_productos`** — nuevas columnas:
- `prod_piezas_caja` INT NULL DEFAULT NULL — factor de conversión (ej. 12). `NULL` o `<=1` = producto de unidad única, sin cambios de comportamiento.
- `prod_unidad_pieza` VARCHAR(30) NULL DEFAULT NULL — etiqueta de la unidad suelta (ej. "pieza"). Solo se usa cuando `prod_piezas_caja > 1`.

**`rc_sum_stock`** — nueva columna:
- `cant_cajas` INT NOT NULL DEFAULT 0 — cajas cerradas disponibles.
- `cantidad` (ya existente) pasa a significar "piezas sueltas disponibles para repartir" en productos doble-unidad; en productos de unidad única sigue siendo el total, sin cambios.

## Funciones nuevas/modificadas (`RC/includes/12-Sum.php`)

- `sum_add_producto(...)` / `sum_update_producto(...)`: agregan parámetros opcionales `$piezas_caja = null, $unidad_pieza = null` al final (compatible hacia atrás).
- `sum_update_stock_add($prod_id, $cantidad)` (usada por recepción manual de pedidos y por la creación automática de pedidos vía carga de Excel con requisición): si el producto tiene `prod_piezas_caja > 1`, la cantidad recibida se suma a `cant_cajas` (llega en unidad de compra = caja). Si no, se suma a `cantidad` como hoy. **Sin cambios de firma.**
- `sum_update_stock_add_full($prod_id, $cant_piezas, $cant_cajas)` — nueva función, usada **solo** por Carga de Stock Inicial (Excel). Suma `$cant_piezas` directo a `cantidad` y `$cant_cajas` directo a `cant_cajas`, sin ninguna conversión/ruteo (el Excel ya trae los dos números clasificados).
- `sum_abrir_caja($prod_id, $useradd)` — nueva función. Requiere `cant_cajas >= 1`; en un solo UPDATE resta 1 de `cant_cajas` y suma `prod_piezas_caja` a `cantidad`. Devuelve `false` si no hay cajas disponibles (mismo patrón de guarda por `WHERE cant_cajas >= 1` que ya usa `sum_update_stock_sub`).
- `sum_migrar_stock_a_cajas($prod_id, $cajas_iniciales, $piezas_caja)` — nueva función, usada solo al activar doble-unidad por primera vez en un producto con stock existente. Resta `$cajas_iniciales * $piezas_caja` de `cantidad` y suma `$cajas_iniciales` a `cant_cajas`, en una transacción/UPDATE con guarda `WHERE cantidad >= (cajas_iniciales*piezas_caja)`.

## Cambios por archivo

### `12-cat_producto_a.php` (agregar) y `12-edit_product.php` (editar)
- Checkbox "Se compra por caja, se reparte por pieza" que revela dos campos: "Piezas por caja" (número entero ≥2) y "Unidad de pieza" (select, mismas opciones que `$unidad_labels` sin "caja", default "pieza"). Si no se marca, ambos se guardan `NULL`.
- **Solo en editar, y solo la primera vez que se activa** (el producto no tenía `prod_piezas_caja` antes, ahora sí, y su stock actual `cantidad > 0`): aparece un campo adicional "¿Cuántas de esas unidades ya son cajas cerradas?" (número, default 0, opcional). Al guardar, si es mayor a 0, se valida `cajas_iniciales * piezas_caja <= cantidad_actual` y se llama `sum_migrar_stock_a_cajas()`. Si ya estaba en doble-unidad de antes, este campo no se vuelve a mostrar (es una migración de una sola vez, no una edición recurrente).

### `12-control_stock_al.php`
- Para productos con `prod_piezas_caja > 1`, la celda "Cantidad" muestra dos líneas ("X cajas cerradas" / "Y piezas sueltas") en vez del número único, más un botón "Abrir caja" (deshabilitado si `cant_cajas = 0`). Productos de unidad única se ven exactamente igual que hoy.
- Nuevo POST handler `action=abrir_caja` al inicio del archivo (mismo patrón que el `action=cancel` de `12-control_pedidos_a.php`), llama `sum_abrir_caja()` y hace `sum_log()`.

### `12-add_distribucion_al.php`
- La columna "Unidad" (y el `data-unidad` del select de producto) usa `prod_unidad_pieza` cuando el producto es doble-unidad, en vez de `prod_unidad`, porque la distribución siempre es por pieza.

### `12-cargar_stock_a.php` y `12-plantilla_stock_a.php`
- Se agrega una novena columna al Excel: `cant_cajas` (opcional, entero, default 0), después de `cantidad`. `cantidad` sigue significando "piezas sueltas" a agregar.
- Validación por fila: si el producto referenciado (por `prod_clave`, ya existente) **no** es doble-unidad, `cant_cajas` debe venir vacío o en 0 — error si trae un valor mayor. Si el producto es doble-unidad, `cant_cajas` es libre (puede ser 0).
- Filas que crean productos nuevos (no encontrados por `prod_clave`) siempre crean productos de unidad única — no se puede definir `prod_piezas_caja` desde el Excel — por lo tanto esas filas deben traer `cant_cajas = 0`, error si no.
- El procesamiento cambia de `sum_update_stock_add($prod_id, $cantidad)` a `sum_update_stock_add_full($prod_id, $cantidad, $cant_cajas)` para todas las filas.
- El detalle del pedido generado (`rc_sum_pedidos_det.cant_sol`/`cant_rec`, vía `sum_add_pedido_det_recibido`) guarda el total en piezas equivalentes: `$cantidad + ($cant_cajas * prod_piezas_caja)`, para que el detalle del pedido (`12-view_pedido_a.php`) siga mostrando una sola cifra consistente y trazable, independiente de cómo quedó repartido el stock entre cajas y piezas sueltas.
- Panel de instrucciones y tablas de vista previa actualizados con la columna nueva.

## Validaciones / casos borde

- `prod_piezas_caja` debe ser `NULL` o un entero ≥2 (1 no tiene sentido como factor de conversión).
- "Abrir caja" bloqueado si `cant_cajas = 0` (mensaje: "No hay cajas cerradas disponibles para abrir.").
- Migración manual de cajas iniciales: si `cajas_iniciales * piezas_caja > cantidad_actual`, error ("No puedes marcar más cajas cerradas de las que el stock actual permite.") y no se guarda el cambio de unidad hasta corregir.
- Carga de Excel: fila con `cant_cajas > 0` para un producto que no es doble-unidad → error de validación en el preview, misma mecánica que los demás errores de fila hoy (no se aborta todo el archivo, se listan las filas con problema).
- Reinterpretación retroactiva: **no ocurre sola**. Un producto existente con stock que se marca doble-unidad, si el usuario no captura "cajas iniciales" (deja el campo en 0/vacío), todo su stock actual permanece como piezas sueltas — comportamiento por default seguro, ya cubierto por el punto de migración manual arriba.
