# Código de lugar para confirmar entregas (módulo Suministros)

## Contexto

En el módulo de Suministros (`RC/12-*.php`) ya existe el flujo de Distribución: Almacén (`RC/12-add_distribucion_al.php`) elige un lugar de un catálogo (`find_all('places')`) y arma una entrega de productos, que se guarda de inmediato con `dist_estado = 1` ("Entregado") — hoy no hay ningún paso de confirmación entre "armar la entrega" y "quedar registrada como entregada".

Cada lugar ya cuenta con su propia página (`RC/12-mis_requisiciones.php`, acceso `page_require_level(9)` + `pla_us > 0`) donde ve y crea requisiciones.

Se agrega un **código de lugar**: una especie de NIP de 8 caracteres que cada lugar configura una sola vez (y puede reemplazar cuando quiera) desde su propia página. Cuando Almacén arma una entrega hacia ese lugar, el sistema debe pedir ese código como confirmación antes de guardar la distribución; si el lugar no tiene código configurado, o el código no coincide, la entrega no se crea.

## Alcance

- Un lugar configura/reemplaza su código de 8 caracteres alfanuméricos desde `12-mis_requisiciones.php`.
- Administración (o Informática) puede ver y resetear el código de cualquier lugar desde una página nueva.
- Al confirmar una entrega en `12-add_distribucion_al.php`, se exige el código correcto del lugar seleccionado; sin código configurado o con código incorrecto, no se guarda nada.
- El código se guarda cifrado (reversible), no hasheado, porque tanto Administración como el encargado del lugar deben poder consultarlo (verlo) después de creado.

Fuera de alcance:
- No se toca `12-recibir_pedido_a.php` (Administración recibiendo de proveedores) — es un flujo distinto, sin relación con lugares/oficialías.
- No hay generación automática/aleatoria de código; tanto el lugar como Administración lo capturan a mano.
- No se modifica el menú lateral dinámico (`layouts/menu.php`) — la navegación se resuelve con botones dentro de páginas ya existentes, como en el resto del módulo.

## Cifrado (reutilizando utilidades existentes)

El proyecto ya tiene cifrado reversible con OpenSSL en `RC/includes/functions.php`:
```php
function encri_d_block($str){ return openssl_encrypt($str, CIPV_C_4, ENCK_C_4); }
function decri_d_block($str){ return openssl_decrypt($str, CIPV_C_4, ENCK_C_4); }
```
Se reutilizan tal cual (mismo juego de constantes `CIPV_C_4`/`ENCK_C_4` ya usado en otras partes del sistema) — no se crea un juego de claves nuevo ni una función de cifrado distinta.

- Al guardar: se normaliza el código a mayúsculas y sin espacios (`strtoupper(trim($codigo))`) y se guarda `encri_d_block(...)` del resultado.
- Al mostrarlo (panel del lugar, tabla de Administración): `decri_d_block($row['codigo'])`.
- Al validar en la entrega: se descifra el valor guardado y se compara contra el código capturado (también normalizado a mayúsculas/trim) — no se compara texto cifrado contra cifrado.

## Modelo de datos

Tabla nueva, sin modificar `places` (tabla compartida por otros módulos del sistema):

```sql
CREATE TABLE IF NOT EXISTS `rc_sum_lugar_codigo` (
  `id`        INT(11) NOT NULL AUTO_INCREMENT,
  `lugar_id`  INT(11) NOT NULL,
  `codigo`    VARCHAR(255) NOT NULL,
  `us_mod`    INT(11) NOT NULL DEFAULT '0',
  `active`    TINYINT(1) NOT NULL DEFAULT '1',
  `first_mov` DATETIME DEFAULT NULL,
  `last_mov`  DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lugar_id` (`lugar_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8
```
`codigo` es `VARCHAR(255)` (no `VARCHAR(8)`) porque guarda el texto cifrado, no los 8 caracteres originales. Se agrega al arreglo `$tables` de `RC/12-install.php`, igual que las demás tablas del módulo (mismo mecanismo del instalador ya existente).

Un único registro vigente por `lugar_id` (restricción `UNIQUE`): configurar un código nuevo hace `UPDATE`, no un segundo `INSERT`.

## Funciones nuevas (`RC/includes/12-Sum.php`)

- `sum_get_lugar_codigo($lugar_id)` → fila (`id`, `lugar_id`, `codigo` cifrado, `last_mov`, ...) o `null` si el lugar no ha configurado ninguno.
- `sum_set_lugar_codigo($lugar_id, $codigo_plano, $useradd)` → normaliza (mayúsculas/trim), cifra con `encri_d_block`, `INSERT ... ON DUPLICATE KEY UPDATE codigo=VALUES(codigo), us_mod=VALUES(us_mod), last_mov=NOW()`.
- `sum_check_lugar_codigo($lugar_id, $codigo_plano)` → `bool`. Busca el registro; si no existe, `false`. Si existe, descifra y compara contra `strtoupper(trim($codigo_plano))`.
- `sum_all_lugares_con_codigo()` → todos los `places` con `LEFT JOIN` a `rc_sum_lugar_codigo`, para la tabla de Administración (trae el cifrado tal cual; el descifrado se hace en la página al mostrarlo, fila por fila).

Todo alta/reemplazo de código se registra con `sum_log('rc_sum_lugar_codigo', $lugar_id, '<ACCION>', '<detalle>', $useradd)`:
- `'CONFIGURAR_CODIGO'` cuando lo hace el propio lugar desde `12-mi_codigo_lugar.php`.
- `'RESET_CODIGO_ADMIN'` cuando lo hace Administración desde la página nueva.
- En ambos casos, **el valor del código nunca se incluye en `log_detalle`** (ni en claro ni cifrado) — el detalle solo indica quién/cuándo, ej. `"Lugar ID:{$lugar_id}"`.

## Páginas

### `RC/12-mis_requisiciones.php` (lugar) — navegación
Se agrega un botón nuevo "Info del Código" junto a "Nueva Requisición", que enlaza a `12-mi_codigo_lugar.php` (página separada, no un panel inline — ajuste pedido tras la primera versión de este spec).

### `RC/12-mi_codigo_lugar.php` (lugar) — página nueva
- Mismo control de acceso que `12-mis_requisiciones.php` (`page_require_level(9)` + `pla_us > 0`).
- Muestra el código actual descifrado (vía `sum_get_lugar_codigo` + `decri_d_block`) o "Aún no configurado" si no existe, junto con la fecha de última actualización (`last_mov`).
- Formulario aparte con un input de texto (maxlength 8, patrón `[A-Za-z0-9]{8}`, obligatorio) y botón "Guardar / Reemplazar código". Sirve tanto para configurarlo la primera vez como para resetearlo después — no hay distinción de flujo, siempre es "capturar el código actual".
- Al guardar: valida formato (exactamente 8 caracteres alfanuméricos) en servidor, llama `sum_set_lugar_codigo`, `sum_log('CONFIGURAR_CODIGO')`, mensaje de éxito, recarga la misma página.
- Botón "Regresar" → `12-mis_requisiciones`.

### `RC/12-control_codigos_lugares_a.php` (Administración) — página nueva
- Acceso: bloquea si `$secure_dep !== '8' && $secure_dep !== '1'` (mismo patrón que `12-control_requisiciones_a.php`, `12-control_pedidos_a.php`).
- Tabla con los 166 lugares (`sum_all_lugares_con_codigo()`): nombre del lugar, código actual descifrado (o "No configurado"), fecha de última modificación (`last_mov`).
- Filtro de texto simple en JS (client-side, sin recargar) por nombre de lugar — la tabla es larga y no hay paginación en el servidor, igual de simple que el resto de tablas administrativas del módulo.
- Por fila, dos formas de reemplazar el código de ese lugar:
  - Input + botón "Guardar" (captura manual, misma validación de formato que en la página del lugar).
  - Botón "Generar y Guardar" (con confirmación `confirm()`): genera un código aleatorio de 8 caracteres server-side con `sum_generar_codigo_lugar()` (usa `random_int`, charset `A-Z0-9`) y lo guarda de inmediato, sin pasar por el campo de texto.
- Al guardar (por cualquiera de las dos vías): `sum_set_lugar_codigo`, `sum_log('RESET_CODIGO_ADMIN')` (el detalle indica si fue generado aleatoriamente), mensaje de éxito — en el caso de generación aleatoria, el mensaje incluye el código nuevo para que el admin lo pueda comunicar al lugar — recarga la misma página (la tabla ya muestra el código actualizado, descifrado).
- Botón "Regresar" → `12-control_requisiciones_a`.

### `RC/12-control_requisiciones_a.php` — navegación
Se agrega un botón nuevo "Códigos de Lugares" → `12-control_codigos_lugares_a`.

## `RC/12-add_distribucion_al.php` — gate de confirmación

- El formulario (lugar + observaciones + productos) se mantiene exactamente igual que hoy.
- El botón "Guardar Distribución" deja de enviar el formulario directo: al hacer clic, si el formulario pasa las validaciones HTML5 que ya tiene (`required` en lugar/producto/cantidad), se abre un modal nuevo "Confirmar Entrega" (mismo patrón Bootstrap que el modal de detalle ya existente en `12-control_distribuciones_al.php`) pidiendo el código del lugar seleccionado (input de 8 caracteres, autofocus).
- Al confirmar en el modal: se copia ese valor a un input oculto (`lugar_codigo`) dentro del formulario real y se dispara el submit — sigue siendo un único POST, igual que hoy.
- En el handler POST, **antes** de crear la distribución (antes de `sum_add_distribucion`): se valida con `sum_check_lugar_codigo($lugar_id, $_POST['lugar_codigo'])`.
  - Si el lugar no tiene código configurado → mensaje: *"Este lugar aún no tiene un código configurado. Debe configurarlo en Mis Requisiciones antes de poder recibir una entrega."* → `redirect('12-add_distribucion_al')`, no se crea nada.
  - Si el código no coincide → *"El código ingresado no coincide con el código del lugar."* → mismo redirect, no se crea nada.
  - Si coincide → continúa exactamente igual que hoy (descuento de stock, `sum_add_distribucion`, `sum_add_distribucion_det`, `sum_log('DISTRIBUIR')`, etc., sin cambios).
- El selector de "Lugar de entrega" (`<select name="lugar_id">`) no cambia: sigue mostrando todos los lugares igual que hoy, sin marcar cuáles tienen o no código configurado (el bloqueo ocurre al guardar, no al seleccionar).

## Manejo de errores / validaciones

- Formato de código inválido (no son exactamente 8 caracteres alfanuméricos) en cualquiera de las dos pantallas de captura → mensaje de advertencia, no se guarda, se regresa al formulario.
- `sum_check_lugar_codigo` trata "sin registro" y "código no coincide" como dos mensajes distintos (ver arriba) para que el usuario sepa si el problema es que nadie lo configuró o que se equivocó al escribirlo.
- El código nunca viaja ni se muestra en la URL (siempre por POST), y nunca se escribe en texto plano en los logs (`rc_sum_log`).

## Riesgos / consideraciones

- El cifrado reutilizado (`encri_d_block`/`decri_d_block`, AES sin IV explícito) es reversible por diseño — cualquiera con acceso a la clave del servidor (`ENCK_C_4`) y a la base de datos podría descifrar todos los códigos. Esto es aceptable para este caso de uso (confirmación tipo NIP, no una contraseña de alta seguridad) y es exactamente la misma exposición que ya acepta el resto del sistema para los otros datos cifrados con este mismo mecanismo.
- Como cualquiera de las dos partes (Almacén o el lugar) puede escribir el código en el modal, esto es una confirmación de proceso, no un control de acceso fuerte — coincide con lo que ya se acordó en la conversación.
