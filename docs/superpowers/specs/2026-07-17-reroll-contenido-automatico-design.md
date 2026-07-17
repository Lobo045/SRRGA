# Botón "Actualizar ahora" (reroll) para contenido automático

## Contexto

El tablón de `/home` tiene tres notas automáticas (efeméride, imagen del día, alerta de festivos), todas cacheadas 1x/día (o 1x/año para festivos) en la tabla `contenido_automatico`, con un panel admin en `RC/home-anuncios_admin.php` que ya lista cada tipo con su estado activo/desactivado (ver specs previos: `2026-07-14-nota-efemerides-design.md`, `2026-07-14-imagen-del-dia-design.md`, `2026-07-14-dias-festivos-design.md`).

Problema real: si la imagen del día no es apropiada para oficina o la efeméride resulta poco interesante, hoy no hay forma de cambiarla sin esperar al refresco automático del día (o año) siguiente. El usuario pidió un botón de "reroll" para forzar un refresco inmediato.

## Alcance

- Botón "Actualizar ahora" por fila en el panel admin de contenido automático (`RC/home-anuncios_admin.php`), que dispara un refetch inmediato saltándose el chequeo de vigencia de caché (y el de `activo`, para poder previsualizar antes de reactivar un tipo desactivado).
- Columna de vista previa en esa misma tabla, mostrando el contenido cacheado actual (texto para efeméride/festivos, thumbnail para imagen).
- Refactor interno en `RC/includes/sql.php`: se extrae la lógica de "guardar lo que regresó el fetch" a una función compartida, para no duplicarla entre el refresco perezoso normal y el forzado.

Fuera de alcance:
- No hay límite de frecuencia al botón (ver justificación en el diseño ya aprobado: es admin-only, bajo volumen).
- No se agrega el botón ni la vista previa a `/home` — solo vive en el panel admin.
- No se agrega historial de versiones previas del contenido (cada reroll sobrescribe, no se guarda lo anterior).

## Refactor del motor (`RC/includes/sql.php`)

Se extrae de `obtener_contenido_automatico()` la parte que llama al callback, mezcla los campos con los valores previos, y hace el `UPDATE`, a una función interna nueva:

```php
function _guardar_fetch_contenido_automatico($tipo, $fetch_callback, $fila_actual)
{
  global $db;
  $campos = ['titulo', 'contenido', 'url', 'imagen_url', 'credito_texto', 'credito_url'];
  $nuevo  = call_user_func($fetch_callback);

  $valores = [];
  foreach ($campos as $campo) {
    $valores[$campo] = ($nuevo !== null && array_key_exists($campo, $nuevo)) ? $nuevo[$campo] : $fila_actual[$campo];
  }

  $set_sql = "fecha='" . $db->escape(date('Y-m-d')) . "'";
  foreach ($campos as $campo) {
    $v = $valores[$campo];
    $set_sql .= ", {$campo}=" . (is_null($v) ? 'NULL' : "'" . $db->escape($v) . "'");
  }
  $db->query("UPDATE contenido_automatico SET {$set_sql}, updated_at=NOW() WHERE tipo='" . $db->escape($tipo) . "'");

  return [
      'ok'      => ($nuevo !== null),                                // ¿el fetch en sí tuvo éxito?
      'valores' => empty($valores['titulo']) ? null : $valores,       // contenido final (nuevo o heredado)
  ];
}
```

`obtener_contenido_automatico()` queda con el mismo comportamiento público de hoy (regresa `null` o la fila), solo que cuando decide refrescar, llama a esta función y usa `['valores']` del resultado — el flag `'ok'` no le interesa a esa función pública, solo al reroll (ver abajo).

Nueva función pública:

```php
function forzar_refresco_contenido_automatico($tipo, $fetch_callback)
{
  global $db;
  if (!tableExists('contenido_automatico')) return ['ok' => false, 'valores' => null];
  $row = find_by_sql("SELECT * FROM contenido_automatico WHERE tipo='" . $db->escape($tipo) . "' LIMIT 1");
  if (empty($row)) return ['ok' => false, 'valores' => null];
  return _guardar_fetch_contenido_automatico($tipo, $fetch_callback, $row[0]);
}
```

No revisa `activo` ni la fecha cacheada — siempre refresca. Sí requiere que la fila exista (mismo criterio que el resto del motor: la fila se crea una sola vez por el `INSERT` inicial que ya le entregamos al usuario por cada tipo). Regresa **tanto** si el fetch tuvo éxito (`'ok'`) **como** el contenido final (`'valores'`), porque el admin necesita saber si de verdad cambió algo, no solo si quedó contenido visible — importante para el mensaje que ve en `home-anuncios_admin.php` (ver siguiente sección).

## `RC/home-anuncios_admin.php`

- Mapa `$auto_fetchers = ['efemeride' => 'fetch_efemeride_wikimedia', 'imagen' => 'fetch_imagen_del_dia_wikimedia', 'dias_festivos' => 'fetch_dias_festivos_mx'];` (mismos nombres de tipo que ya usa `$auto_labels`).
- Handler nuevo:
  ```php
  if (isset($_GET['auto_reroll']) && tableExists('contenido_automatico')) {
      $tipo = $_GET['auto_reroll'];
      if (array_key_exists($tipo, $auto_fetchers)) {
          $resultado = forzar_refresco_contenido_automatico($tipo, $auto_fetchers[$tipo]);
          if ($resultado['ok']) {
              $session->msg('s', "Contenido actualizado.");
          } elseif ($resultado['valores']) {
              $session->msg('d', "La fuente externa no respondió; se conservó el contenido anterior.");
          } else {
              $session->msg('d', "No se pudo obtener contenido y no había nada cacheado antes.");
          }
      }
      redirect('home-anuncios_admin', false);
  }
  ```
  `$tipo` se valida contra las llaves de `$auto_fetchers` (whitelist) antes de usarse en cualquier consulta — no se concatena directo del `$_GET`. El mensaje distingue explícitamente "sí cambió" de "falló y se quedó igual", para que el admin sepa si vale la pena volver a intentar.
- La tabla de contenido automático gana una columna "Vista previa" entre "Estado" y "Acciones":
  - `dias_festivos`: `"<n> festivos cacheados para <año>"` (cuenta el JSON de `contenido` y usa la sustring de `fecha`).
  - `imagen`: `<img>` chico (60px alto) apuntando a `imagen_url`, o "Sin imagen cacheada" si está vacío.
  - Cualquier otro tipo (incluye `efemeride` y futuros tipos de solo texto): primeros ~80 caracteres de `contenido`, o "Sin contenido cacheado" si está vacío.
- Columna "Acciones" gana un botón `<a href="home-anuncios_admin?auto_reroll=<?php echo urlencode($tipo); ?>" class="btn btn-xs btn-warning">🔄 Actualizar ahora</a>` junto al de activar/desactivar que ya existe.

## Manejo de errores

- Si el fetch falla (`'ok' => false`) pero ya había contenido cacheado, la fila conserva ese contenido anterior (mismo "no pisar con vacío" que ya tiene el motor) y el admin ve un mensaje que aclara que no cambió nada — no un falso "actualizado".
- Si el fetch falla y nunca hubo nada cacheado (`'valores' => null`), no se rompe la página; el admin ve el mensaje correspondiente y la vista previa de esa fila sigue mostrando "Sin contenido cacheado".
- `$_GET['auto_reroll']` con un tipo que no está en `$auto_fetchers` (URL manipulada a mano): el `if` no entra, no pasa nada, redirige igual.
