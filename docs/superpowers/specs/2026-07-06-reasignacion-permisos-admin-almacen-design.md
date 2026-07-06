# Reasignación de permisos: Administración / Almacén (módulo Suministros)

## Contexto

En el módulo de Suministros (`RC/12-*.php`), el flujo actual reparte responsabilidades así:

- **Administración** (depto 8): crea el catálogo de productos y genera los pedidos de compra.
- **Almacén** (depto 10): recibe la mercancía de los pedidos, controla el stock y distribuye a los lugares.
- **Informática** (depto 1): acceso total a todo el módulo, en ambos escenarios (antes y después de este cambio).

Cambio de negocio solicitado: **Administración pasa a encargarse también de recibir los pedidos** (marcar qué llegó). **Almacén se queda únicamente con la distribución** a los lugares. El control de stock queda **compartido** entre ambos, porque Administración lo necesita para saber qué recibió y Almacén lo necesita para saber qué puede repartir.

## Alcance

Este cambio es puramente de **permisos y navegación** dentro de páginas ya existentes. No se modifica:
- La lógica de negocio de recepción (suma de stock, actualización de estado del pedido).
- El esquema de base de datos.
- Las funciones en `RC/includes/12-Sum.php`.

## Cambios por archivo

### Renombrados
Los archivos usan el sufijo `_a` para Administración y `_al` para Almacén. Como estas dos páginas pasan a ser de Administración, se renombran para mantener la convención:

| Archivo actual | Archivo nuevo |
|---|---|
| `RC/12-control_pendientes_al.php` | `RC/12-control_pendientes_a.php` |
| `RC/12-recibir_pedido_al.php` | `RC/12-recibir_pedido_a.php` |

### Permisos (chequeo `$secure_dep`)

| Página | Antes | Después |
|---|---|---|
| `12-control_pendientes_a.php` (renombrada) | `!== '10' && !== '1'` → bloquea | `!== '8' && !== '1'` → bloquea |
| `12-recibir_pedido_a.php` (renombrada) | `!== '10' && !== '1'` → bloquea | `!== '8' && !== '1'` → bloquea |
| `12-control_stock_al.php` | `!== '10' && !== '1'` → bloquea | `!== '8' && !== '10' && !== '1'` → bloquea (comparte Admin + Almacén) |
| `12-add_distribucion_al.php`, `12-control_distribuciones_al.php` | Almacén (10) / Info (1) | **sin cambio** |
| `12-cat_producto_a.php`, `12-add_pedido_tabla_a.php`, `12-control_pedidos_a.php`, `12-view_pedido_a.php`, `12-edit_product.php` | Admin (8) / Info (1) | **sin cambio** |
| `12-mis_entregas.php` | cualquier usuario con lugar asignado | **sin cambio** |

### Navegación / botones

- **`12-control_pedidos_a.php`** (hub de Administración): se agrega un botón nuevo **"Pedidos Pendientes"** en el panel de Botones, apuntando a `12-control_pendientes_a`.
- **`12-control_pendientes_a.php`** (renombrada): el botón "Regresar" cambia su destino de `12-control_stock_al` a **`12-control_pedidos_a`**.
- **`12-recibir_pedido_a.php`** (renombrada): mismos botones y redirecciones internas que hoy (Regresar, Cancelar, redirect tras guardar), solo actualizando las URLs al nuevo nombre de archivo (`12-control_pendientes_a`).
- **`12-control_stock_al.php`** (compartida): los dos botones de acción se muestran condicionalmente según el departamento del usuario actual:
  - "Pedidos Pendientes" → visible solo si `$secure_dep === '8' || $secure_dep === '1'`.
  - "Nueva Distribución" → visible solo si `$secure_dep === '10' || $secure_dep === '1'`.
  - El botón "Regresar" (a `home.php`) y la tabla de existencias se muestran siempre, sin condición.

### Referencias a actualizar
Todas las apariciones de las URLs viejas dentro del código deben apuntar a los nuevos nombres de archivo:
- `RC/12-control_stock_al.php` (enlace a "Pedidos Pendientes")
- Dentro de las propias páginas renombradas (self-links, `redirect()`, script de `12-recibir_pedido_a.php` que redirige tras guardar vía AJAX)

## Fuera de alcance
- No se toca `12-add_distribucion_al.php` ni `12-control_distribuciones_al.php`: la distribución sigue siendo exclusiva de Almacén, sin cambios de comportamiento.
- No se renombra `12-control_stock_al.php` a pesar de compartirse entre departamentos (mantiene el sufijo `_al` porque su origen/función principal — controlar existencias que Almacén distribuye — no cambia; solo se amplía quién puede verla).

## Riesgos / consideraciones
- Cualquier acceso directo por URL a `12-control_pendientes_al` o `12-recibir_pedido_al` (marcador guardado, enlace externo) dejará de funcionar tras el renombrado. Como este es un sistema interno de intranet sin URLs públicas indexadas, se considera un riesgo aceptable.
- Usuarios de Almacén que antes accedían a "Pedidos Pendientes"/"Recibir Pedido" verán el mensaje estándar "No tienes permiso para acceder a esta sección" si intentan entrar por URL directa después del cambio.
