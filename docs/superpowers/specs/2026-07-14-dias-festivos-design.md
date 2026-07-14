# Alerta de día festivo en el tablón de /home

## Contexto

Esta sesión ya construyó dos notas automáticas en el tablón de `/home` (efeméride, imagen del día), ambas cacheadas en una tabla genérica `contenido_automatico` (una fila por `tipo`, refresco perezoso de máximo 1 intento externo por día). Ver `docs/superpowers/specs/2026-07-14-imagen-del-dia-design.md` para el diseño de esa tabla y el motor `obtener_contenido_automatico()`.

El usuario, que trabaja en oficina, pidió una alerta de días festivos/hábiles de México. Se validó en vivo `https://date.nager.at/api/v3/PublicHolidays/{año}/MX` (gratis, sin API key), que regresa los ~15 festivos oficiales del año con nombre en español.

A diferencia de la efeméride/imagen (contenido que cambia cada día), los festivos de un año no cambian — refrescar la caché una vez al día sería desperdiciar la llamada externa. Se necesita una granularidad de caché **anual**, no diaria.

## Alcance

- Generalizar `obtener_contenido_automatico()` (en `RC/includes/sql.php`) para aceptar una granularidad de caché (`'diaria'`, ya usada por efeméride/imagen; `'anual'`, nueva) en vez de asumir siempre comparación por día.
- Nueva fuente `tipo='dias_festivos'` en la tabla `contenido_automatico` (fila nueva, no tabla nueva): `contenido` guarda el listado de festivos del año como JSON.
- Función `dia_festivo_relevante_hoy()` que decide si hay algo que mostrar hoy (hoy es festivo, o el siguiente día hábil lo es).
- Nueva nota en el tablón de `RC/home.php`, visible solo cuando `dia_festivo_relevante_hoy()` regresa algo.
- Nueva fila en el panel admin de contenido automático (`RC/home-anuncios_admin.php`), reusando la tabla/toggle que ya existe ahí.

Fuera de alcance:
- No se ajusta el cálculo de `fecha_exp` en anuncios ni las fechas de Control de Pedidos/Requisiciones para saltar festivos — eso quedó explícitamente como una fase futura separada, no parte de este cambio.
- No se prefetch el año siguiente en diciembre (ver "Limitación aceptada" abajo).
- No se agregan festivos locales/estatales, solo los oficiales nacionales que regresa la API.

## Generalización del motor de caché (`RC/includes/sql.php`)

`obtener_contenido_automatico($tipo, $fetch_callback, $granularidad = 'diaria')`:

- La columna `fecha` la sigue controlando el motor, no el callback (como ya pasa hoy): al refrescar, siempre se guarda `date('Y-m-d')` (la fecha real del intento), sea éxito o falla. Esto no cambia con la granularidad nueva.
- Lo único que cambia según `$granularidad` es la **comparación de lectura** que decide si toca refrescar:
  - `'diaria'` (default, comportamiento actual sin cambios): refresca cuando `fila.fecha != date('Y-m-d')`.
  - `'anual'` (nueva): refresca cuando `substr(fila.fecha, 0, 4) != date('Y')` — compara solo el año, así que una fila cacheada en cualquier fecha de este año sigue siendo válida hasta que cambie el año.
- El resto del motor (guardar solo los campos que el callback sí devolvió, actualizar `updated_at`, no pisar con vacío si falla) no cambia.

Las llamadas existentes (`obtener_efemeride_hoy()`, `obtener_imagen_del_dia()`) no cambian — su tercer argumento usa el default `'diaria'`.

## `fetch_dias_festivos_mx()`

Nueva función de fetch. Llama a `https://date.nager.at/api/v3/PublicHolidays/{date('Y')}/MX` (timeout 3s, mismo patrón `curl_init` que las otras). Si la respuesta es 200 y trae un array de festivos:

```php
return [
    'titulo'    => 'Festivos ' . date('Y'), // solo para que el motor detecte "hay caché" (mismo chequeo que usa para efeméride/imagen); no se muestra en el widget
    'contenido' => json_encode(array_map(function ($f) {
        return ['fecha' => $f['date'], 'nombre' => $f['localName']];
    }, $data)),
];
```

(`fecha` no la regresa el callback — la controla el motor, ver sección anterior.)

Si falla o la respuesta viene vacía, regresa `null` (el motor conserva el listado del año anterior, si había). Es importante que el callback siempre incluya `titulo` — el motor genérico usa esa columna (no `contenido`) para decidir si una fila cacheada tiene datos válidos, mismo chequeo que ya usan efeméride e imagen del día; sin `titulo`, un cache-hit se vería incorrectamente como vacío.

## `dia_festivo_relevante_hoy()`

```php
function dia_festivo_relevante_hoy()
{
  $cache = obtener_contenido_automatico('dias_festivos', 'fetch_dias_festivos_mx', 'anual');
  if (empty($cache['contenido'])) return null;
  $festivos = json_decode($cache['contenido'], true);
  if (empty($festivos)) return null;

  $hoy = date('Y-m-d');
  foreach ($festivos as $f) {
    if ($f['fecha'] === $hoy) return ['cuando' => 'hoy', 'nombre' => $f['nombre'], 'fecha' => $hoy];
  }

  $cursor = new DateTime();
  do { $cursor->modify('+1 day'); } while (in_array($cursor->format('N'), [6, 7]));
  $siguiente = $cursor->format('Y-m-d');
  foreach ($festivos as $f) {
    if ($f['fecha'] === $siguiente) return ['cuando' => 'proximo', 'nombre' => $f['nombre'], 'fecha' => $siguiente];
  }

  return null;
}
```

`'cuando'` distingue el texto que se muestra: "Hoy es día festivo: {nombre}" vs "El {fecha en formato d/m} es día festivo: {nombre}".

## Render en `RC/home.php`

- `$dia_festivo = dia_festivo_relevante_hoy();` junto a las otras dos llamadas.
- Se agrega a la condición del tablón: `!empty($anuncios) || !empty($efemeride) || !empty($imagen_dia) || !empty($dia_festivo)`.
- Nota nueva (estilo `.nota`, mismo patrón que la efeméride) insertada **antes** del `foreach` de anuncios, en cuarta posición: efeméride → imagen del día → día festivo → anuncios de usuarios. Color de fondo distinto (rojo/naranja, para que destaque como aviso) y badge "Festivo".

## Admin (`RC/home-anuncios_admin.php`)

- `INSERT INTO contenido_automatico (tipo, activo) VALUES ('dias_festivos', 1);` (parte del SQL que se le entrega al usuario).
- Se agrega `'dias_festivos' => 'Alerta de día festivo'` a `$auto_labels` — la tabla de toggles ya existente recoge la fila nueva automáticamente, sin tocar el HTML del panel.

## Manejo de errores

- Mismo comportamiento que las otras fuentes, sin excepción por granularidad: el motor marca `fecha = date('Y-m-d')` tanto si el fetch tiene éxito como si falla — así se evita que, si `date.nager.at` está caído, cada visitante del tablón dispare un nuevo intento con timeout de 3s. Para `'anual'` esto tiene el mismo efecto práctico (la comparación de lectura solo mira el año), solo que el valor guardado es la fecha real del intento en vez del 1 de enero. Si la primera consulta del año falla y no había festivos cacheados de un año anterior, la nota de "día festivo" simplemente no aparece por el resto de ese año (se reintenta hasta el siguiente 1 de enero). Es un caso de bajo riesgo — `date.nager.at` es un proyecto abierto y estable, a diferencia de las APIs de chistes/frases descartadas antes en esta conversación — y el costo de fallar es bajo (una nota informativa de menos, no algo crítico).
- Si `$_GET` trae un `auto_toggle` con un tipo que no existe en la tabla, el `UPDATE ... WHERE tipo='...'` simplemente no afecta filas (comportamiento ya existente, sin cambios).

## Limitación aceptada

En los últimos días de diciembre, si el "próximo día hábil" cae en enero del año siguiente, esa fecha no estará cacheada todavía (el refresco anual solo ocurre cuando cambia `date('Y')`) y no se detectará como festivo. Afecta como máximo un par de días al año (ej. 30-31 de diciembre si el 1 de enero es lunes). No se resuelve con prefetch del año siguiente para no complicar el diseño por un caso tan marginal.
