# Filtro y búsqueda en Control de Pedidos (módulo Suministros)

## Contexto

`12-control_pedidos_a.php` hoy lista todos los pedidos sin filtro ni paginación (`sum_all_pedidos()`). Con la carga de stock vía Excel generando pedidos automáticamente (uno por cada requisición distinta del archivo), Administración necesita poder encontrar rápido "los pedidos que ya se entregaron" (estado Completo) y ubicar los que vinieron de una requisición específica.

## Alcance

- Filtro por estado (Pendiente/Parcial/Completo/Cancelado) en `12-control_pedidos_a.php`.
- Buscador de texto que encuentra coincidencias en folio, descripción o número de requisición.
- Paginación, mismo patrón ya usado en `12-control_stock_al.php`.
- Columna nueva "Requisición" en la tabla.

Fuera de alcance:
- No se agrega filtro por fecha ni por lugar (no hay concepto de lugar en pedidos, solo en distribución/requisiciones).
- No se toca `12-view_pedido_a.php` ni el resto del flujo de pedidos.

## Funciones nuevas (`RC/includes/12-Sum.php`)

Mismo patrón que las de stock (`sum_stock_where_filtro` / `sum_stock_filtrado_total` / `sum_stock_filtrado`):

- `sum_pedidos_where_filtro($estado, $buscar)` → arma el `WHERE` (siempre `p.active='1'`; agrega `p.ped_estado='{estado}'` si `$estado !== ''`; agrega `(p.ped_folio LIKE '%buscar%' OR p.ped_desc LIKE '%buscar%' OR p.ped_req_folio LIKE '%buscar%')` si `$buscar !== ''`).
- `sum_pedidos_filtrado_total($estado, $buscar)` → `COUNT(*)` con ese `WHERE`.
- `sum_pedidos_filtrado($estado, $buscar, $limit, $offset)` → `SELECT p.*, CONCAT_WS(...) AS user_name` con `LEFT JOIN users`, ese `WHERE`, `ORDER BY p.first_mov DESC`, `LIMIT/OFFSET`.

## `12-control_pedidos_a.php`

- Lee `$_GET['estado']`, `$_GET['buscar']`, `$_GET['pagina']`, `$_GET['por_pagina']` (default 20), igual que ya hace `12-control_stock_al.php`.
- Panel de filtros nuevo (select de estado + input de texto + botón Filtrar/Limpiar) sobre la tabla.
- Tabla: se agrega columna "Requisición" (`$p['ped_req_folio']`, "—" si vacío) entre "Descripción" y "Estado".
- Pie de tabla con selector de registros por página y selector de página, mismo bloque ya usado en Control de Stock (reutilizado tal cual, mismo pequeño script de `onchange`).
- El botón "Cancelar" por fila y el resto de la tabla no cambian.

## Manejo de errores / validaciones
- Sin resultados tras filtrar → misma fila "No hay pedidos registrados." que ya existe hoy.
- Parámetros de filtro ausentes → se tratan como "sin filtro" (comportamiento actual: todos los pedidos), igual que ya hace Control de Stock.
