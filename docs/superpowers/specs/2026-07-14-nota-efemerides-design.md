# Nota automática de efemérides en el tablón de /home

## Contexto

`RC/home.php` pinta un tablón de corcho (`.tablon-wrap`) con los anuncios aprobados de la tabla `anuncios`. Hoy el tablón entero se oculta si no hay anuncios activos (`if (!empty($anuncios))`, línea 51), así que en días sin anuncios `/home` no muestra nada interesante.

Se investigaron APIs públicas gratuitas de chistes/frases en español para llenar ese espacio; ninguna resultó confiable (se probaron en vivo `frasedeldia.azurewebsites.net` y `phrasesapi.onrender.com`, ambas caídas). La API de Wikimedia "On this day" (`https://es.wikipedia.org/api/rest_v1/feed/onthisday/events/{mes}/{dia}`) sí respondió en vivo, es en español, no requiere API key y está respaldada por infraestructura de Wikipedia.

El proyecto no tiene cliente HTTP propio, ni caché persistente, ni cron — cualquier refresco diario debe ser "lazy" (se dispara en la primera visita del día a `/home`, no en segundo plano).

## Alcance

- Nueva tabla `efemerides` (una sola fila) que actúa como flag on/off + caché diario del evento mostrado.
- En `RC/home.php`: lógica de lectura/refresco de esa fila y renderizado de una nota fija (siempre primera) en el tablón, con el mismo look de sticky note que usan los anuncios.
- El tablón deja de ocultarse cuando no hay anuncios de usuarios: ahora se muestra siempre que la nota de efemérides esté activa y tenga contenido.
- Checkbox de activar/desactivar agregado a `RC/home-anuncios_admin.php`.

Fuera de alcance:
- No se toca el flujo de aprobación de anuncios de usuarios (`home-anuncios_user.php`, `home-anuncios_admin.php` fuera del nuevo checkbox).
- No hay cron ni job en segundo plano: el refresco ocurre dentro de la request normal de `/home`.
- No se guarda historial de efemérides pasadas; la tabla solo guarda la del día actual.
- No se traducen ni filtran los eventos por contenido sensible — se usa el primer evento tal cual lo entrega Wikimedia.

## Esquema de base de datos

Tabla nueva, una sola fila (`id=1`), a crear manualmente en la BD (no hay sistema de migraciones en el proyecto):

```sql
CREATE TABLE efemerides (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  fecha DATE NULL,
  titulo VARCHAR(255) NULL,
  contenido TEXT NULL,
  url VARCHAR(500) NULL,
  updated_at DATETIME NULL
);

INSERT INTO efemerides (id, activo) VALUES (1, 1);
```

- `activo`: controlado por el admin desde `home-anuncios_admin.php`.
- `fecha`: fecha (`Y-m-d`) del contenido cacheado en `titulo`/`contenido`/`url`. Se compara contra `date('Y-m-d')` en cada carga para decidir si hay que refrescar.
- `contenido`: texto del evento, recortado a 300 caracteres si es más largo.
- `url`: liga al artículo de Wikipedia del evento (si Wikimedia la trae en `pages[0].content_urls.desktop.page`), usada como link "Leer más" en la nota. Puede quedar `NULL` si el evento no trae página asociada.

## Flujo en `RC/home.php`

Nueva función `obtener_efemeride_hoy()` en `RC/includes/sql.php` (mismo archivo donde viven las demás funciones `find_*`/`count_by_*`), que:

1. Lee la fila única de `efemerides` con `find_by_sql`.
2. Si `activo == 0` → regresa `null` (no se llama a la API, no se renderiza nada).
3. Si `activo == 1` y `fecha == date('Y-m-d')` → regresa `titulo`/`contenido`/`url` guardados (cero llamadas externas).
4. Si `activo == 1` y `fecha` es distinta a hoy (o `NULL`):
   - Llama a `https://es.wikipedia.org/api/rest_v1/feed/onthisday/events/{mes}/{dia}` vía `curl` con timeout de 3s (`CURLOPT_TIMEOUT`, `CURLOPT_CONNECTTIMEOUT`).
   - En ambos casos (éxito o falla) se actualiza `fecha = date('Y-m-d')`, para que en esa misma request quede marcado el intento y no se vuelva a llamar a la API en visitas posteriores del mismo día (evita que, si Wikimedia está caído, cada visitante dispare un nuevo intento con timeout de 3s).
   - Si la respuesta es HTTP 200 y trae `events[0]`: además arma `titulo = "Un día como hoy"`, `contenido` = texto del primer evento (recortado a 300 caracteres) y `url` = liga del artículo si existe, y los guarda junto con `fecha`.
   - Si la llamada falla, tarda más de 3s, o no trae eventos: `titulo`/`contenido`/`url` **no se tocan** (se deja lo que ya hubiera de un día anterior, si lo hay). Si nunca hubo contenido guardado (`titulo IS NULL`), la función regresa `null` y no se reintenta hasta el día siguiente.

`RC/home.php` llama a `obtener_efemeride_hoy()` junto con la consulta de `$anuncios` que ya existe. El bloque `<?php if (!empty($anuncios)): ?>` que envuelve todo el tablón cambia a `if (!empty($anuncios) || !empty($efemeride))`.

## Render

Dentro de `.tablon-notas`, antes del `foreach ($anuncios as $an)`, si `$efemeride` no es `null` se pinta una nota adicional reusando la clase `.nota` (mismo tamaño/sombra/pin que las demás), con estas diferencias:
- Color fijo distinto a la rotación de `$nota_colores` (para que se distinga visualmente de los anuncios de usuarios), p. ej. un azul claro dedicado.
- Badge `"Efeméride"` en vez de `"General"`/`"Solo tu área"`.
- Título: `$efemeride['titulo']` ("Un día como hoy").
- Contenido: `$efemeride['contenido']`.
- Si `$efemeride['url']` no es null, un link `"Leer más »"` al final que abre el artículo de Wikipedia en pestaña nueva.
- No lleva pie de autor/fecha de expiración (esos campos no aplican).
- Rotación/`margin-top` aleatorios igual que las demás notas, pero siempre en la primera posición del `tablon-notas` (no se mezcla con el `foreach`).

## Checkbox admin (`RC/home-anuncios_admin.php`)

Un bloque simple arriba de la lista de anuncios pendientes:
- Muestra el estado actual (`activo` de la fila `efemerides`).
- Un form con un checkbox + botón "Guardar", que hace `UPDATE efemerides SET activo=... WHERE id=1` y redirige de vuelta a la misma página con un mensaje de confirmación (mismo patrón `$session->msg('s', ...)` que ya usa el archivo).

## Manejo de errores

- Tabla `efemerides` sin fila (`id=1` no existe) → `obtener_efemeride_hoy()` regresa `null`, tablón se comporta como si la función estuviera desactivada (no se rompe la página).
- Llamada a Wikimedia con timeout/error de red/JSON inválido → se sirve el contenido cacheado de un día anterior si existe (aunque quede desactualizado el resto del día); si no existe nunca, no se muestra la nota, sin error visible al usuario. En ambos casos el reintento a la API queda para el día siguiente (no en la próxima visita), para no repetir llamadas fallidas en cada carga de `/home`.
- Evento sin `pages[0]` o sin `content_urls` → `url` queda `NULL`, la nota se muestra sin el link "Leer más".
- Texto del evento más largo a 300 caracteres → se trunca con `mb_substr` + "…" para no romper el layout de la sticky note.
