# Módulo 12 — Suministros

Control de insumos de oficina (papelería, limpieza, consumibles) del Registro Civil: catálogo de productos, pedidos de compra, recepción, stock, distribución a los 166 lugares/oficialías, y requisiciones que los lugares levantan hacia Administración.

> Este documento es la referencia técnica (código, tablas, funciones). Para instrucciones de uso día a día dirigidas a Administración, Almacén y Lugares, ver [09-MANUAL-USUARIO-SUMINISTROS.md](09-MANUAL-USUARIO-SUMINISTROS.md).

Todas las páginas viven en `RC/12-*.php`. Todas las funciones de negocio están centralizadas en **[RC/includes/12-Sum.php](../RC/includes/12-Sum.php)**, cargado desde `RC/includes/load.php` junto con el resto de módulos (ver [03-MODULOS.md](03-MODULOS.md)).

---

## Roles y permisos

El control de acceso no usa una tabla de roles propia: reutiliza `users.user_dept` (departamento) contra la tabla `user_area` ya existente en el sistema.

| Rol | `user_dept` | Departamento | Qué hace |
|---|---|---|---|
| **Administración** | `8` | Administracion | Catálogo de productos, pedidos de compra, recepción de pedidos, gestión de requisiciones de lugares, códigos de lugar |
| **Almacén** | `10` | Almacen | Distribución a lugares (única función que conserva) |
| **Informática** | `1` | Informatica | Acceso total a todo el módulo (superusuario funcional) |
| **Lugar** (oficialía) | cualquiera, vía `users.pla_us` | — | Genera requisiciones, ve sus entregas recibidas, configura su código de confirmación |

Cada página valida el departamento al inicio con el mismo patrón:

```php
$secure_dep = remove_junk(ucfirst($user['user_dept']));
if ($secure_dep !== '8' && $secure_dep !== '1') {
  $session->msg('d', 'No tienes permiso para acceder a esta sección.');
  redirect('home.php');
}
```

Las páginas de "lugar" no filtran por departamento — filtran por `users.pla_us > 0` (el usuario debe tener un lugar asignado), igual que ya lo hacía `12-mis_entregas.php` antes de este módulo.

**Nota histórica:** originalmente Almacén recibía los pedidos y Administración solo los generaba. Se reasignó para que Administración controle todo el ciclo pedido→recepción, dejando a Almacén únicamente la distribución. `12-control_stock_al.php` quedó compartida entre ambos departamentos porque los dos la necesitan (Administración para ver qué recibió, Almacén para saber qué puede repartir). Detalle completo en `docs/superpowers/specs/2026-07-06-reasignacion-permisos-admin-almacen-design.md`.

---

## Convención de nombres de archivo

| Sufijo | Significado |
|---|---|
| `_a` | Página exclusiva de Administración |
| `_al` | Página exclusiva de Almacén (histórico; hoy solo distribución) |
| sin sufijo | Página de lugar, o de uso compartido |

---

## Mapa de páginas

### Catálogo y pedidos (Administración)

| Archivo | Función |
|---|---|
| `12-cat_producto_a.php` | Alta/edición/baja de productos del catálogo (modal + tabla) |
| `12-edit_product.php` | Edición de un producto (formulario de página completa) |
| `12-cargar_stock_a.php` | Carga masiva de stock inicial vía Excel (ver sección dedicada) |
| `12-plantilla_stock_a.php` | Descarga la plantilla `.xlsx` en blanco para la carga masiva |
| `12-control_pedidos_a.php` | Hub de Administración: lista de pedidos, enlaces a Nuevo Pedido, Catálogo, Pedidos Pendientes, Requisiciones |
| `12-add_pedido_tabla_a.php` | Alta de pedido: tabla de productos agrupada por tipo, con checkbox + cantidad + buscador |
| `12-add_pedido_a.php` | Versión anterior de alta de pedido (uno-por-uno); ya no está enlazada, se conserva por si se necesita |
| `12-view_pedido_a.php` | Detalle de un pedido (folio, estado, productos solicitados/recibidos) |
| `12-control_pendientes_a.php` | Lista de pedidos con recepción pendiente/parcial |
| `12-recibir_pedido_a.php` | Captura de recepción (cantidades recibidas por línea, vía AJAX a `12-save_recepcion.php`) |
| `12-save_recepcion.php` | Endpoint AJAX que aplica la recepción: suma stock, actualiza `cant_rec`, recalcula estado del pedido |

### Stock y distribución (Administración + Almacén)

| Archivo | Función |
|---|---|
| `12-control_stock_al.php` | Tabla de existencias con filtros (tipo/estado/buscar) y paginación; botones condicionados por departamento |
| `12-data_stock.php` | Endpoint de datos auxiliares para stock (AJAX) |
| `12-add_distribucion_al.php` | Alta de distribución hacia un lugar (Almacén), con confirmación por código de lugar |
| `12-save_distribucion.php` | Endpoint que guarda la distribución tras validar el código |
| `12-control_distribuciones_al.php` | Historial de distribuciones, con modal de detalle |
| `12-data_distribucion_det.php` | Endpoint AJAX que alimenta ese modal de detalle |

### Requisiciones (Lugares + Administración)

| Archivo | Función |
|---|---|
| `12-mis_requisiciones.php` | Pantalla del lugar: botón Nueva Requisición, últimas 5 abiertas, últimas 5 cerradas, detalle |
| `12-add_requisicion.php` | Alta de requisición (mismo componente de tabla que Nuevo Pedido) + fecha necesaria + descripción |
| `12-control_requisiciones_a.php` | Bandeja de Administración: todas las requisiciones, filtro por estado, cambio de estado + nota de respuesta |

### Entregas y código de lugar (Lugares)

| Archivo | Función |
|---|---|
| `12-mis_entregas.php` | Historial de distribuciones recibidas por el lugar del usuario |
| `12-mi_codigo_lugar.php` | El lugar configura/reemplaza su código de 8 caracteres para confirmar entregas |
| `12-control_codigos_lugares_a.php` | Administración ve/resetea el código de cualquiera de los 166 lugares |

### Instalación

| Archivo | Función |
|---|---|
| `12-install.php` | Crea las 12 tablas del módulo (`CREATE TABLE IF NOT EXISTS`, seguro de re-ejecutar) |

---

## Flujo completo

```
ADMINISTRACIÓN                    ALMACÉN                      LUGAR
──────────────                    ───────                      ─────
Catálogo de Productos
        │
Nuevo Pedido ──────────────► Pedido (estado: Pendiente)
        │
Control de Pedidos
        │
Pedidos Pendientes
        │
Recibir Pedido ─────────────► Suma stock, pedido pasa a
                                Parcial o Completo
                                                            Nueva Requisición
                                                                    │
Requisiciones de Lugares ◄─────────────────────────────── (Pendiente)
        │
Cambia estado + nota
(En Proceso/Cerrada/Negada/
 Editada/Cancelada)
                                                            Ve el estado y la
                                                            nota en Mis
                                                            Requisiciones
                                                                    │
                              Control de Stock                     │
                                     │                              │
                              Nueva Distribución ──────────────────►│
                              (pide código de confirmación             Ve la entrega en
                               del lugar, resta stock)                 Mis Entregas
```

La requisición **no** dispara automáticamente una distribución — es solo una bandeja de solicitud/respuesta. Cuando Administración la aprueba, Almacén crea la distribución por su cuenta desde `12-add_distribucion_al.php`, como cualquier otra. (Decisión explícita para no sobre-construir; ver spec de requisiciones.)

---

## Modelo de datos

Las 12 tablas del módulo, con prefijo `rc_sum_`, creadas por `12-install.php`.

### `rc_sum_productos` — Catálogo
| Columna | Tipo | Notas |
|---|---|---|
| `id` | INT PK AI | |
| `prod_nombre` | VARCHAR(150) | |
| `prod_clave` | VARCHAR(14) | opcional |
| `prod_precio` | DECIMAL(10,2) | |
| `prod_desc` | VARCHAR(300) | opcional |
| `prod_tipo` | TINYINT(1) | 1=Papelería, 2=Limpieza, 3=Consumible/Otro |
| `prod_unidad` | VARCHAR(30) | texto libre (pieza, caja, paquete, litro, millar, etc.) |
| `us_add`, `us_mod`, `active`, `first_mov`, `last_mov` | | campos estándar del módulo |

### `rc_sum_pedidos` / `rc_sum_pedidos_det`
Pedido de compra (folio `PED-{año}-{consecutivo}`) y sus líneas. `ped_estado`: 1=Pendiente, 2=Parcial, 3=Completo, 4=Cancelado. `pedidos_det` guarda `cant_sol` (solicitada) y `cant_rec` (recibida acumulada).

### `rc_sum_recepcion` / `rc_sum_recepcion_det`
Cada evento de recepción de un pedido (puede haber varios por pedido si llega en partes). `recepcion_det` marca `discrepancia` cuando `cant_rec != cant_sol` de esa entrega.

### `rc_sum_stock`
Existencias actuales por producto (`UNIQUE KEY prod_id` — un solo renglón por producto). `sum_update_stock_add()` hace `INSERT ... ON DUPLICATE KEY UPDATE cantidad = cantidad + X` (nunca reemplaza, siempre suma).

### `rc_sum_distribucion` / `rc_sum_distribucion_det`
Entrega de Almacén hacia un lugar (`dist_lugar` → FK lógica a `places.id`). `dist_estado`: 1=Entregado, 2=Cancelado.

### `rc_sum_requisicion` / `rc_sum_requisicion_det`
Solicitud de un lugar hacia Administración. `req_estado`: 1=Pendiente, 2=En Proceso, 3=Editada, 4=Cerrada, 5=Negada, 6=Cancelada. `req_nota` es la respuesta de Administración, visible para el lugar.

### `rc_sum_lugar_codigo`
Código de 8 caracteres por lugar (`UNIQUE KEY lugar_id`), usado para confirmar distribuciones. Columna `codigo` es `VARCHAR(255)` porque guarda el valor **cifrado** (no hasheado — debe poder descifrarse para mostrarlo), vía `encri_d_block()` / `decri_d_block()` (OpenSSL, ya existentes en `RC/includes/functions.php`, constantes `CIPV_C_4`/`ENCK_C_4` de `config.php`).

### `rc_sum_log`
Bitácora genérica de todo el módulo: `log_tabla`, `log_ref_id`, `log_accion`, `log_detalle`, `us_log`, `first_mov`. Todas las acciones relevantes (crear pedido, cancelar, recibir, distribuir, cambiar estado de requisición, configurar código) llaman a `sum_log(...)`.

---

## Funciones principales de `RC/includes/12-Sum.php`

| Sección | Funciones |
|---|---|
| Catálogo | `sum_all_productos`, `sum_find_producto`, `sum_find_producto_by_clave`, `sum_add_producto`, `sum_update_producto`, `sum_deactivate_producto` |
| Pedidos | `sum_all_pedidos`, `sum_find_pedido`, `sum_pedido_det`, `sum_add_pedido`, `sum_add_pedido_det`, `sum_cancel_pedido`, `sum_pedidos_pendientes` |
| Recepción | `sum_add_recepcion`, `sum_add_recepcion_det`, `sum_update_stock_add`, `sum_update_pedido_det_cant_rec`, `sum_update_pedido_estado`, `sum_recepciones_by_pedido`, `sum_recepcion_det` |
| Stock | `sum_all_stock`, `sum_stock_by_producto`, `sum_stock_resumen`, `sum_stock_where_filtro`, `sum_stock_filtrado_total`, `sum_stock_filtrado` |
| Distribución | `sum_all_distribuciones`, `sum_distribuciones_by_place`, `sum_find_distribucion`, `sum_distribucion_det`, `sum_add_distribucion`, `sum_add_distribucion_det`, `sum_update_stock_sub`, `sum_cancel_distribucion` |
| Requisiciones | `sum_add_requisicion`, `sum_add_requisicion_det`, `sum_requisiciones_by_lugar_abiertas`, `sum_requisiciones_by_lugar_cerradas`, `sum_all_requisiciones`, `sum_find_requisicion`, `sum_requisicion_det`, `sum_cancel_requisicion`, `sum_update_requisicion_estado` |
| Código de lugar | `sum_get_lugar_codigo`, `sum_generar_codigo_lugar`, `sum_set_lugar_codigo`, `sum_check_lugar_codigo`, `sum_all_lugares_con_codigo` |
| Log | `sum_log` |

`sum_add_producto()` retorna el `id` insertado (no un booleano) — es la función que usa `12-cargar_stock_a.php` para encadenar inmediatamente el alta de stock inicial del producto recién creado.

---

## Carga de stock inicial vía Excel

`12-cargar_stock_a.php` + `12-plantilla_stock_a.php`. Usa `PhpOffice\PhpSpreadsheet` (ya estaba en `RC/libs/composer/`, usada por otros módulos).

**Formato esperado** (fila 1 = encabezados exactos):

| `prod_nombre` | `prod_clave` | `prod_precio` | `prod_tipo` | `prod_unidad` | `cantidad` |
|---|---|---|---|---|---|
| obligatorio | opcional | numérico | Papelería / Limpieza / Consumible/Otro | texto libre | entero ≥ 0 |

Flujo en dos pasos, sin librería de sesión externa — usa `$_SESSION['stock_import_preview']`:

1. **Subir** → se parsea con `IOFactory::load()`, se valida fila por fila (encabezados, tipos, numéricos — comas de separador de miles como `"1,300.00"` se limpian antes de validar). Cada fila cae en uno de tres grupos: **nuevos** (sin coincidencia de `prod_clave`), **actualizar** (coincide con un producto activo — se le suma la cantidad al stock que ya tenía) o **error** (con motivo). Nada se guarda todavía.
2. **Confirmar** → recorre lo clasificado en sesión y aplica `sum_add_producto`/`sum_update_producto` + `sum_update_stock_add` por fila, con un solo registro resumen en `rc_sum_log`.

`12-plantilla_stock_a.php` envuelve toda la generación en `ob_start()` / `ob_end_clean()` antes de escribir el binario del `.xlsx` — necesario porque la cadena de includes de `load.php` puede imprimir *notices* que corrompen un archivo binario si se dejan pasar (nos pasó en producción; causa raíz real fue un `?>` de cierre sobrante en `paginator.php`, ya corregido, pero el buffer queda como red de seguridad general para este tipo de endpoint).

---

## Código de lugar para confirmar entregas

Antes de que Almacén guarde una distribución hacia un lugar, `12-add_distribucion_al.php` pide (vía modal) el código de 8 caracteres de ese lugar y lo valida con `sum_check_lugar_codigo()` **antes** de insertar nada. Si el lugar no tiene código configurado, o no coincide, no se guarda la distribución. El lugar configura su propio código en `12-mi_codigo_lugar.php`; Administración puede verlo/resetearlo (o generarle uno aleatorio) desde `12-control_codigos_lugares_a.php`. El valor nunca se registra en claro en `rc_sum_log`.

---

## Specs de diseño originales

Cada pieza de este módulo se diseñó primero como spec antes de implementarse, en `docs/superpowers/specs/`:

- `2026-07-06-reasignacion-permisos-admin-almacen-design.md`
- `2026-07-06-requisiciones-de-lugares-design.md`
- `2026-07-06-codigo-lugar-entrega-design.md`
- `2026-07-07-carga-stock-inicial-excel-design.md`

Ahí está el razonamiento y las alternativas consideradas para cada decisión; este documento describe el resultado final.
