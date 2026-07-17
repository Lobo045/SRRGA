# Obra de arte del día (Metropolitan Museum of Art)

## Contexto

El tablón de `/home` ya tiene tres fuentes de contenido automático (efeméride, imagen del día, alerta de festivos) cacheadas en `contenido_automatico`, con refresco perezoso y un botón "Actualizar ahora" en el admin (`docs/superpowers/specs/2026-07-14-imagen-del-dia-design.md`, `2026-07-17-reroll-contenido-automatico-design.md`).

Se detectó que "imagen del día" (Wikimedia Commons Picture of the Day) tiene una limitación real: Wikimedia solo publica **una** imagen destacada por día calendario, así que el botón "Actualizar ahora" no puede traer nada distinto el mismo día — por eso se le quitó el botón a esa fuente.

Se validó en vivo la API pública del Metropolitan Museum of Art (sin API key):
- `https://collectionapi.metmuseum.org/public/collection/v1/search?hasImages=true&isHighlight=true&isPublicDomain=true&q=*` — regresa ~2,289 IDs de obras destacadas, con imagen, en dominio público.
- `https://collectionapi.metmuseum.org/public/collection/v1/objects/{id}` — detalle de una obra (título, artista, fecha, imagen, crédito).

Se probaron 3 IDs al azar de esa lista y los 3 trajeron imagen y dominio público confirmado (Van Gogh, Poussin, Turner). Con ~2,289 opciones, esta fuente sí puede aprovechar el botón de reroll de verdad.

## Alcance

- Nueva fuente `tipo='arte'` en `contenido_automatico` (fila nueva, misma tabla, sin cambios de schema).
- `fetch_arte_del_dia_met()` en `RC/includes/sql.php`, con reintento si el objeto elegido no trae imagen.
- Nueva nota en `RC/home.php`, quinta posición fija del tablón, reusando `.nota-polaroid` (mismo patrón que imagen del día).
- Entrada en `$auto_labels` y `$auto_fetchers` en `RC/home-anuncios_admin.php` (esta fuente sí lleva botón de reroll, a diferencia de imagen del día).

Fuera de alcance:
- No se cachea la lista de ~2,289 IDs por separado — se pide en cada refresco/reroll. El `/search` regresa solo un array de IDs (JSON chico y rápido); cachearlo aparte sería una segunda dimensión de caché para un ahorro marginal.
- No se filtra por departamento/clasificación del Met (pintura vs escultura vs textil, etc.) — cualquier obra destacada con imagen y dominio público es válida.
- No se valida contenido "apropiado para oficina" más allá de lo que ya filtra `isHighlight=true&isPublicDomain=true` (obras destacadas y de dominio público del propio museo) — incluso con eso, si algo no convence, para eso está el botón de reroll.

## `fetch_arte_del_dia_met()`

```php
function fetch_arte_del_dia_met()
{
  $url_search = 'https://collectionapi.metmuseum.org/public/collection/v1/search?hasImages=true&isHighlight=true&isPublicDomain=true&q=*';
  $ids = _met_curl_json($url_search);
  if (empty($ids['objectIDs'])) return null;

  for ($intento = 0; $intento < 3; $intento++) {
    $id     = $ids['objectIDs'][array_rand($ids['objectIDs'])];
    $objeto = _met_curl_json('https://collectionapi.metmuseum.org/public/collection/v1/objects/' . intval($id));
    if (empty($objeto) || empty($objeto['primaryImage'])) continue;

    $autor       = trim($objeto['artistDisplayName'] ?? '');
    $fecha_obra  = trim($objeto['objectDate'] ?? '');
    $subtitulo   = trim($autor . ($fecha_obra !== '' ? ", {$fecha_obra}" : ''));

    return [
        'titulo'        => $objeto['title'] ?: 'Obra de arte del día',
        'contenido'     => $subtitulo !== '' ? $subtitulo : ($objeto['medium'] ?? ''),
        'url'           => $objeto['objectURL'] ?? null,
        'imagen_url'    => $objeto['primaryImage'],
        'credito_texto' => 'The Metropolitan Museum of Art',
        'credito_url'   => $objeto['objectURL'] ?? null,
    ];
  }

  return null; // 3 intentos sin imagen válida — se reintenta en el siguiente refresco/reroll
}

/*--------------------------------------------------------------*/
/* Helper: GET + json_decode con el mismo timeout/User-Agent que
   ya usan las demás fuentes. Evita repetir el bloque curl_init 2
   veces dentro de fetch_arte_del_dia_met().
/*--------------------------------------------------------------*/
function _met_curl_json($url)
{
  $ch = curl_init($url);
  curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_TIMEOUT        => 3,
      CURLOPT_CONNECTTIMEOUT => 3,
      CURLOPT_HTTPHEADER     => ['User-Agent: SRRGA-intranet/1.0 (tablon de anuncios)'],
  ]);
  $resp      = curl_exec($ch);
  $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);

  if ($resp === false || $http_code !== 200) return null;
  return json_decode($resp, true);
}
```

Nota: `_met_curl_json()` es un helper privado exclusivo de esta fuente (prefijo `_met_`, mismo criterio de "función interna" que `_guardar_fetch_contenido_automatico()`). No se generaliza para las demás fuentes (efeméride/imagen/festivos) porque cada una ya tiene su propio bloque `curl_init` simple de una sola llamada — extraerlo ahí sería tocar código que ya funciona sin necesidad real, fuera del alcance de este cambio.

## Registro del tipo nuevo

```sql
INSERT INTO contenido_automatico (tipo, activo) VALUES ('arte', 1);
```

## Render en `RC/home.php`

Misma estructura que la nota de imagen del día (`.nota-polaroid`, click para ampliar con `verImgAnuncio()`, línea de crédito), como quinta nota fija: efeméride → imagen del día → festivo → **arte** → anuncios de usuarios. `$arte_dia = obtener_contenido_automatico('arte', 'fetch_arte_del_dia_met');` se agrega junto a las otras llamadas, y entra a la condición del tablón (`!empty($anuncios) || !empty($efemeride) || !empty($imagen_dia) || !empty($dia_festivo) || !empty($arte_dia)`).

## Admin (`RC/home-anuncios_admin.php`)

- `$auto_labels['arte'] = 'Obra de arte del día';`
- `$auto_fetchers['arte'] = 'fetch_arte_del_dia_met';` (a diferencia de `imagen`, que se dejó fuera a propósito por no soportar reroll real — ver `2026-07-17-reroll-contenido-automatico-design.md`).
- La columna de vista previa ya existente en la tabla admin necesita un ajuste: hoy decide el tipo de preview con `elseif ($ac['tipo'] === 'imagen')` (hardcoded al nombre del tipo), así que "arte" caería en la rama de texto genérico y no mostraría la miniatura — justo lo que el admin necesita ver para juzgar si la imagen es apropiada. Se cambia esa condición por `elseif (!empty($ac['imagen_url']))`, es decir, "si esta fila tiene una imagen cacheada, muéstrala", sin importar el tipo. Con eso, `imagen` y `arte` comparten la misma rama de preview automáticamente, y cualquier fuente futura con imagen también la mostraría sin tocar este código otra vez.

## Manejo de errores

Igual que las demás fuentes: si `fetch_arte_del_dia_met()` regresa `null` (búsqueda falla, o 3 intentos sin imagen válida), se conserva el contenido cacheado anterior si existía, o no se muestra la nota si nunca hubo caché. El reintento ocurre en el siguiente refresco perezoso (día siguiente) o cuando el admin le dé clic a "Actualizar ahora".
