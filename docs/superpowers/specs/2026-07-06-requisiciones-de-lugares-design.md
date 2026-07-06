# Requisiciones de Lugares (módulo Suministros)

## Contexto

Los "lugares" (oficialías, 166 registradas en `places`) ya reciben insumos vía Distribución (`rc_sum_distribucion`), y los usuarios ligados a un lugar (`users.pla_us`) pueden ver esas entregas en `12-mis_entregas.php`. No existe hoy ninguna forma de que un lugar **solicite** insumos por su cuenta: hoy solo Administración genera pedidos de compra y Almacén decide qué distribuir.

Esta funcionalidad agrega un "oficio de requisición": un lugar pide explícitamente qué productos necesita y para cuándo, Administración lo revisa y responde con un estado, y (fuera de este alcance) Almacén eventualmente lo atiende creando una Distribución normal, sin ningún vínculo automático en el código.

## Alcance

Dentro de esta primera versión:
- Un lugar puede crear una requisición eligiendo productos del catálogo existente (`rc_sum_productos`) y cantidades, más una fecha en que los necesita y una descripción/motivo opcional.
- Un lugar puede ver sus últimas 5 requisiciones abiertas y sus últimas 5 cerradas, y cancelar una que siga Pendiente.
- Administración ve todas las requisiciones de todos los lugares y puede cambiar su estado y añadir una nota de respuesta corta.

Fuera de alcance (explícitamente, para no sobre-construir):
- No hay vínculo automático entre una requisición aprobada y la creación de una Distribución — Almacén sigue creando distribuciones de forma completamente manual e independiente, como hoy.
- Administración no tiene una pantalla para editar línea por línea los productos/cantidades de una requisición; el estado "Editada" es solo una etiqueta que Administración aplica manualmente (la comunicación de ajustes de cantidades ocurre fuera del sistema, ej. por teléfono, y se resume en la nota de respuesta).
- No se modifica el menú lateral dinámico (`layouts/menu.php`, alimentado desde base de datos) — la navegación a las páginas nuevas se resuelve con botones dentro de páginas ya existentes.

## Modelo de datos

Seguimos el patrón ya usado por `rc_sum_pedidos` / `rc_sum_pedidos_det`.

### `rc_sum_requisicion`
```sql
CREATE TABLE IF NOT EXISTS `rc_sum_requisicion` (
  `id`                  INT(11) NOT NULL AUTO_INCREMENT,
  `req_folio`           VARCHAR(20) NOT NULL,
  `req_lugar`           INT(11) NOT NULL,
  `req_desc`            VARCHAR(300) DEFAULT NULL,
  `req_fecha_necesidad` DATE DEFAULT NULL,
  `req_estado`          TINYINT(1) NOT NULL DEFAULT '1',
  `req_nota`            VARCHAR(300) DEFAULT NULL,
  `us_add`              INT(11) NOT NULL DEFAULT '0',
  `us_mod`              INT(11) NOT NULL DEFAULT '0',
  `active`              TINYINT(1) NOT NULL DEFAULT '1',
  `first_mov`           DATETIME DEFAULT NULL,
  `last_mov`            DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
```

`req_estado`: 1=Pendiente, 2=En Proceso, 3=Editada, 4=Cerrada, 5=Negada, 6=Cancelada.

Color de badge por estado (siguiendo las clases `label-*` de Bootstrap ya usadas en pedidos/distribución):

| Estado | Clase |
|---|---|
| Pendiente | `label-warning` |
| En Proceso | `label-info` |
| Editada | `label-primary` |
| Cerrada | `label-success` |
| Negada | `label-danger` |
| Cancelada | `label-default` |

### `rc_sum_requisicion_det`
```sql
CREATE TABLE IF NOT EXISTS `rc_sum_requisicion_det` (
  `id`        INT(11) NOT NULL AUTO_INCREMENT,
  `req_id`    INT(11) NOT NULL,
  `prod_id`   INT(11) NOT NULL,
  `cant_sol`  INT(11) NOT NULL DEFAULT '0',
  `active`    TINYINT(1) NOT NULL DEFAULT '1',
  `first_mov` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
```

Ambas tablas se agregan al arreglo `$tables` de `RC/12-install.php` (igual que se hizo con `rc_sum_log`), para que el instalador existente las cree.

### Funciones nuevas en `RC/includes/12-Sum.php`
Siguiendo el estilo ya usado para pedidos/distribución:
- `sum_add_requisicion($lugar_id, $desc, $fecha_necesidad, $folio, $useradd)` → INSERT, retorna `insert_id()`.
- `sum_add_requisicion_det($req_id, $prod_id, $cant_sol)`.
- `sum_requisiciones_by_lugar_abiertas($lugar_id)` → estado IN (1,2,3), `ORDER BY first_mov DESC LIMIT 5`.
- `sum_requisiciones_by_lugar_cerradas($lugar_id)` → estado IN (4,5,6), `ORDER BY last_mov DESC LIMIT 5`.
- `sum_all_requisiciones()` → todas, con JOIN a `places` y `users`, para la bandeja de Administración.
- `sum_find_requisicion($id)`, `sum_requisicion_det($req_id)`.
- `sum_cancel_requisicion($id, $useradd)` → solo si `req_estado = 1`, pone `req_estado = 6`.
- `sum_update_requisicion_estado($id, $estado, $nota, $useradd)` → usado por Administración.

Cada cambio de estado y la creación se registran con `sum_log('rc_sum_requisicion', $req_id, '<ACCION>', '<detalle>', $useradd)`, igual que pedidos/distribución.

## Páginas

### `RC/12-mis_requisiciones.php` (lugar)
- Acceso: `page_require_level(9)` + `pla_us > 0` (idéntico a `12-mis_entregas.php`, sin restricción de departamento).
- Estructura, en este orden:
  1. Botón "Nueva Requisición" → `12-add_requisicion.php`.
  2. Panel "Requisiciones Abiertas" — últimas 5 vía `sum_requisiciones_by_lugar_abiertas()`, con folio, descripción, fecha necesaria, estado (badge de color) y botón "Cancelar" visible solo si `req_estado == 1`.
  3. Panel "Requisiciones Cerradas" — últimas 5 vía `sum_requisiciones_by_lugar_cerradas()`, mismo formato sin botón de cancelar; si el estado es Negada o Cerrada, se muestra `req_nota` si existe.
- Botón "Regresar" → `home.php`.

### `RC/12-add_requisicion.php` (lugar)
- Acceso: igual que la anterior.
- Reutiliza el componente de selección de productos de `12-add_pedido_tabla_a.php` (tablas agrupadas por tipo, checkbox + cantidad deshabilitada hasta marcar, buscador en vivo, contador de seleccionados) — mismo HTML/JS, adaptado a los nombres de campo de esta página.
- Campos adicionales: fecha necesaria (`<input type="date">`, opcional) y descripción/motivo (texto, opcional, como en pedidos).
- Al guardar: genera folio `REQ-{año}-{consecutivo}` (mismo mecanismo de conteo por año que pedidos), llama `sum_add_requisicion` + `sum_add_requisicion_det` por línea, `sum_log(...)`, mensaje de éxito, redirect a `12-mis_requisiciones.php`.
- Validación: al menos un producto marcado con cantidad > 0 (igual que pedidos).

### `RC/12-control_requisiciones_a.php` (Administración)
- Acceso: `$secure_dep !== '8' && $secure_dep !== '1'` → bloquea (mismo patrón que `12-control_pedidos_a.php`).
- Tabla con todas las requisiciones (`sum_all_requisiciones()`): folio, lugar, descripción, fecha necesaria, estado (badge), fecha de creación, acciones.
- Acción por fila: modal o fila expandible para (a) ver el detalle de productos solicitados, (b) cambiar `req_estado` (select con las 6 opciones) y (c) capturar `req_nota` (texto corto) → guarda vía `sum_update_requisicion_estado()`.
- Botón "Regresar" → `12-control_pedidos_a`.

## Navegación (sin tocar el menú dinámico)
- `12-mis_entregas.php`: se agrega botón "Mis Requisiciones" → `12-mis_requisiciones.php`.
- `12-control_pedidos_a.php`: se agrega botón "Requisiciones de Lugares" → `12-control_requisiciones_a.php`.

## Manejo de errores / validaciones
- Igual que en pedidos: si no se marca ningún producto con cantidad > 0, mensaje de advertencia y `redirect()` de vuelta al formulario sin guardar nada.
- `sum_cancel_requisicion` solo aplica el cambio si el estado actual es Pendiente (evita cancelar algo que Administración ya está procesando), igual de estricto que `sum_cancel_pedido`.
- Un usuario sin lugar asignado (`pla_us = 0`) ve el mismo mensaje ya usado en `12-mis_entregas.php` ("Tu usuario no tiene un lugar asignado...") y es redirigido a `home.php`.
