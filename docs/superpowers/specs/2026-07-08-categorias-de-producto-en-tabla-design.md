# Categorías de producto como tabla editable (módulo Suministros)

## Contexto

Las categorías de producto (`prod_tipo`) hoy son un arreglo `$tipos = ['', 'Papelería', 'Limpieza', 'Consumible/Otro', 'Tóner']` duplicado literalmente en 8 archivos (`12-cat_producto_a.php`, `12-edit_product.php`, `12-add_pedido_tabla_a.php`, `12-add_requisicion.php`, `12-control_stock_al.php`, `12-control_requisiciones_a.php`, `12-view_pedido_a.php`, `12-cargar_stock_a.php`). Agregar "Tóner" como 4ª categoría requirió tocar los 8 archivos a mano. Se convierte a una tabla para que Administración pueda agregar, renombrar o desactivar categorías sin tocar código.

## Alcance

- Tabla nueva `rc_sum_categorias`, sembrada con las 4 categorías actuales conservando sus IDs (1-4), para que `rc_sum_productos.prod_tipo` siga funcionando sin ninguna migración de datos.
- Página nueva de Administración para administrar categorías (agregar, renombrar, cambiar color, desactivar).
- Los 8 archivos existentes dejan de tener el arreglo hardcodeado y consultan la tabla en su lugar.

Fuera de alcance:
- No se agrega orden de despliegue configurable (arrastrar para reordenar); se listan por `id`.
- No se permite eliminar una categoría físicamente, solo desactivarla (mismo patrón `active` que el resto del módulo).
- No se toca `rc_sum_productos.prod_tipo` como columna — sigue siendo un `TINYINT` sin llave foránea real, consistente con el resto del sistema (sin FKs físicas en ninguna tabla `rc_sum_*`).

## Modelo de datos

```sql
CREATE TABLE IF NOT EXISTS `rc_sum_categorias` (
  `id`         INT(11) NOT NULL AUTO_INCREMENT,
  `cat_nombre` VARCHAR(50) NOT NULL,
  `cat_color`  VARCHAR(20) NOT NULL DEFAULT 'default',
  `us_add`     INT(11) NOT NULL DEFAULT '0',
  `us_mod`     INT(11) NOT NULL DEFAULT '0',
  `active`     TINYINT(1) NOT NULL DEFAULT '1',
  `first_mov`  DATETIME DEFAULT NULL,
  `last_mov`   DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
```

`cat_color` almacena una clase de badge de Bootstrap ya usada en el resto del módulo: `default`, `primary`, `info`, `success`, `warning`, `danger`.

Se agrega al arreglo `$tables` de `RC/12-install.php`, igual que las demás tablas del módulo. Después del `CREATE TABLE IF NOT EXISTS`, un `INSERT IGNORE` siembra las 4 filas iniciales:

```sql
INSERT IGNORE INTO rc_sum_categorias (id, cat_nombre, cat_color, active, first_mov, last_mov) VALUES
  (1, 'Papelería', 'info', 1, NOW(), NOW()),
  (2, 'Limpieza', 'success', 1, NOW(), NOW()),
  (3, 'Consumible/Otro', 'warning', 1, NOW(), NOW()),
  (4, 'Tóner', 'default', 1, NOW(), NOW());
```

`INSERT IGNORE` para que sea seguro re-ejecutar `12-install.php` sin duplicar filas ni pisar ediciones que Administración ya haya hecho a esas 4 categorías.

## Funciones nuevas (`RC/includes/12-Sum.php`)

- `sum_all_categorias()` → todas las activas, `ORDER BY id ASC`. Es el reemplazo directo del arreglo `$tipos` hardcodeado.
- `sum_find_categoria($id)` → una categoría por id (activa o no, para poder mostrar la etiqueta de productos ya clasificados aunque su categoría se haya desactivado después).
- `sum_add_categoria($nombre, $color, $useradd)` → INSERT, retorna el `id` insertado (mismo patrón que `sum_add_producto` tras su cambio reciente).
- `sum_update_categoria($id, $nombre, $color, $useradd)` → UPDATE.
- `sum_categoria_en_uso($id)` → `int`, cuenta productos activos con ese `prod_tipo`.
- `sum_deactivate_categoria($id)` → primero llama `sum_categoria_en_uso($id)`; si es mayor a 0, no hace nada y retorna `false`. Si es 0, desactiva y retorna `true`.

## Página nueva: `RC/12-control_categorias_a.php`

Mismo patrón visual que `12-cat_producto_a.php`:
- Acceso: Administración (8) / Informática (1).
- Tabla de categorías activas: nombre, badge de muestra con su color, cuántos productos la usan actualmente (vía `sum_categoria_en_uso`), acciones (editar, desactivar).
- Un solo modal "Agregar/Editar Categoría" con nombre (texto, requerido, máx. 50) y color (`<select>` con las 6 opciones, cada `<option>` se previsualiza con su propio badge). El botón "Editar" de cada fila precarga el modal vía JS (`data-id`, `data-nombre`, `data-color` en el botón) y cambia un campo oculto `action` a `edit` antes de enviar — sin página de edición separada como `12-edit_product.php`, porque una categoría son solo dos campos. (Nota: `12-cat_producto_a.php` tiene un `$('#modalEditar')` en su JS que no corresponde a ningún modal real en el HTML — código muerto preexistente, no se usa como referencia).
- Botón "Desactivar": si `sum_categoria_en_uso($id) > 0`, el botón se deshabilita visualmente con tooltip explicando cuántos productos la usan; si igual se manda el POST (ej. por URL directa), el servidor lo rechaza con el mismo mensaje.
- Botón "Regresar" → `12-cat_producto_a`.

## Navegación
`RC/12-cat_producto_a.php`: botón nuevo "Categorías" en el panel de Botones, junto a "Cargar Stock Inicial".

## Refactor de los 8 archivos existentes

En cada uno, se reemplaza:
```php
$tipos = ['', 'Papelería', 'Limpieza', 'Consumible/Otro', 'Tóner'];
```
por una carga dinámica al inicio del archivo:
```php
$categorias = sum_all_categorias();
$tipos = ['']; $tbadge = [''];
foreach ($categorias as $c) {
  $tipos[$c['id']]  = $c['cat_nombre'];
  $tbadge[$c['id']] = $c['cat_color'];
}
```
Esto preserva la forma exacta en que el resto de cada archivo ya usa `$tipos[$id]` / `$tbadge[$id]` — no se toca el HTML de las tablas ni de los badges, solo cómo se llenan esos dos arreglos al principio.

Casos especiales por archivo:
- **`12-cat_producto_a.php` / `12-edit_product.php`**: los `<select name="prod_tipo">` (tanto el dinámico con `while ($i <= count($tipos)-1)` como el hardcodeado de `12-edit_product.php`) recorren `$categorias` en vez de un rango fijo `1..3`/`1..4`. La validación server-side (`$tipo < 1 || $tipo > N`) se reemplaza por comprobar que `$tipo` exista como clave en `$tipos`.
- **`12-cargar_stock_a.php`**: el `$tipo_map` (texto del Excel → id numérico) se construye dinámicamente a partir de `sum_all_categorias()` (nombre en minúsculas → id), en vez de la lista fija actual. Esto significa que si Administración agrega una categoría nueva, automáticamente queda disponible como texto válido en la columna `prod_tipo` del Excel de carga masiva.
- **`12-control_stock_al.php`**: el filtro `<select name="tipo">` (`for ($t = 1; $t <= 4; $t++)`) recorre `$categorias` en vez del rango fijo.

## Manejo de errores / validaciones
- Nombre de categoría vacío o mayor a 50 caracteres → error, no se guarda.
- Intentar desactivar una categoría en uso → mensaje `"No se puede desactivar: N productos usan esta categoría."`, sin cambios en la base de datos.
- Si `12-install.php` se ejecuta en una base de datos donde ya existen productos con `prod_tipo` fuera de 1-4 (no debería pasar, pero por robustez): esos productos simplemente no encontrarán coincidencia en `$tipos[$id]` y PHP emitirá un notice de índice indefinido al mostrar su badge — mismo comportamiento (silencioso, ya tolerado) que tendría hoy el arreglo hardcodeado ante un valor fuera de rango.
