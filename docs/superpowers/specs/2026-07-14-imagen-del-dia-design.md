# Imagen del día + generalización de contenido automático

## Contexto

En esta misma sesión se diseñó (`docs/superpowers/specs/2026-07-14-nota-efemerides-design.md`) pero **aún no se aplicó en producción** una nota de "efeméride" en el tablón de `/home`, cacheada en una tabla `efemerides` de una sola fila. El usuario pidió después agregar una segunda fuente automática — "imagen del día" — y dejó claro que planea seguir agregando más (clima, tipo de cambio, etc.).

Se confirmó en vivo que `https://es.wikipedia.org/api/rest_v1/feed/featured/{año}/{mes}/{dia}` (mismo dominio ya usado para la efeméride) trae un campo `image` con descripción en español y una imagen de Wikimedia Commons:

```json
"image": {
  "title": "File:Belcastel 4.jpg",
  "description": {"text": "El pueblo medieval de Belcastel..."},
  "thumbnail": {"source": "https://upload.wikimedia.org/wikipedia/commons/thumb/.../960px-Belcastel_4.jpg"}
}
```

Dado que habrá más fuentes de contenido automático a futuro, se decidió generalizar el mecanismo de caché en vez de crear una tabla nueva por cada fuente (ver detalle en "Alternativas descartadas").

## Alcance

- Tabla nueva `contenido_automatico`, reemplaza el diseño anterior de `efemerides` (que nunca llegó a crearse en la BD real, así que no hay migración de datos pendiente).
- Refactor de `obtener_efemeride_hoy()` (spec anterior) en un motor genérico de caché + dos funciones de fetch específicas (efeméride, imagen).
- Nueva nota "Imagen del día" en el tablón de `RC/home.php`, reusando el estilo `.nota-polaroid` ya existente.
- Panel admin en `RC/home-anuncios_admin.php` generalizado a una tabla con una fila por tipo de contenido automático.

Fuera de alcance:
- No se agregan todavía las fuentes de clima/tipo de cambio mencionadas como ideas futuras — solo se deja el esquema listo para que sea trivial añadirlas.
- No se descarga copia local de la imagen (hotlink directo a `upload.wikimedia.org`, decisión ya tomada).
- No se toca el flujo de anuncios de usuarios ni el upload manual de imágenes que ya existe.

## Esquema de base de datos

```sql
CREATE TABLE contenido_automatico (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  tipo VARCHAR(30) NOT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  fecha DATE NULL,
  titulo VARCHAR(255) NULL,
  contenido TEXT NULL,
  url VARCHAR(500) NULL,
  imagen_url VARCHAR(500) NULL,
  credito_texto VARCHAR(255) NULL,
  credito_url VARCHAR(500) NULL,
  updated_at DATETIME NULL,
  UNIQUE KEY uk_tipo (tipo)
);

INSERT INTO contenido_automatico (tipo, activo) VALUES ('efemeride', 1);
INSERT INTO contenido_automatico (tipo, activo) VALUES ('imagen', 1);
```

- `imagen_url`, `credito_texto`, `credito_url` son específicos del tipo `imagen` (quedan `NULL` para `efemeride`); `contenido` y `url` se reusan para ambos tipos.
- `UNIQUE KEY uk_tipo` garantiza una sola fila por tipo — el motor de caché siempre hace `UPDATE ... WHERE tipo=...`, nunca inserta filas nuevas en tiempo de ejecución.
- Como la tabla `efemerides` del spec anterior nunca se creó en la BD real, este `CREATE TABLE` reemplaza a aquel; no aplica.

## `RC/includes/sql.php`

**Motor genérico** — `obtener_contenido_automatico($tipo, $fetch_callback)`:

1. Si la tabla no existe → `null`.
2. Lee la fila `WHERE tipo=$tipo`. Si no existe la fila o `activo=0` → `null`.
3. Si `fecha == date('Y-m-d')` → regresa la fila cacheada tal cual (o `null` si `titulo` sigue vacío).
4. Si no: invoca `$fetch_callback()`, que regresa un array asociativo con las llaves que haya podido obtener (`titulo`, `contenido`, `url`, `imagen_url`, `credito_texto`, `credito_url`) o `null` si la llamada externa falló.
   - Los valores no presentes en el resultado del callback conservan el valor previo de la fila (mismo comportamiento de "no pisar con vacío" que ya tenía `obtener_efemeride_hoy()`).
   - `fecha` se actualiza a hoy siempre (éxito o falla), para que quede como máximo un intento externo por día — igual que en el spec anterior.
5. Regresa el contenido final, o `null` si `titulo` sigue vacío tras el intento.

**Funciones de fetch** (una por fuente, cada una solo sabe hacer su llamada HTTP y parsear su respuesta — no tocan la base de datos):

- `fetch_efemeride_wikimedia()`: la lógica ya existente (`onthisday/events/{mes}/{dia}`, timeout 3s, toma `events[0]`, arma `titulo="Un día como hoy"`, `contenido` truncado a 300 caracteres, `url` del artículo).
- `fetch_imagen_del_dia_wikimedia()`: nueva. Llama a `feed/featured/{año}/{mes}/{dia}` (timeout 3s). Si `image` viene en la respuesta: `titulo="Imagen del día"`, `contenido = image.description.text` (truncado a 300 caracteres), `imagen_url = image.thumbnail.source`, `url = credito_url = "https://commons.wikimedia.org/wiki/" + rawurlencode(image.title)` (link al archivo en Commons — `image.title` trae espacios, ej. `"File:Belcastel 4.jpg"`, hay que codificarlo), `credito_texto = "Wikimedia Commons"`.

**Wrappers públicos** (mantienen la forma en que ya los llama `home.php`):

```php
function obtener_efemeride_hoy()   { return obtener_contenido_automatico('efemeride', 'fetch_efemeride_wikimedia'); }
function obtener_imagen_del_dia()  { return obtener_contenido_automatico('imagen',     'fetch_imagen_del_dia_wikimedia'); }
```

## Render en `RC/home.php`

- `$efemeride = obtener_efemeride_hoy();` y `$imagen_dia = obtener_imagen_del_dia();`, junto a la consulta de `$anuncios` que ya existe.
- La condición que envuelve el tablón (aparece dos veces, en el `<style>` y en el `<div class="tablon-wrap">`) pasa a `!empty($anuncios) || !empty($efemeride) || !empty($imagen_dia)`.
- Dentro de `.tablon-notas`, antes del `foreach ($anuncios as $an)`: primero la nota de efeméride (ya existente), después la nota de imagen del día, después los anuncios de usuarios.
- La nota de imagen del día reusa la clase `.nota-polaroid` (mismo tamaño/sombra/click-para-ampliar que ya usan los anuncios tipo `foto`, con `verImgAnuncio()` para el modal de ampliar):
  ```html
  <div class="nota-polaroid" style="transform:rotate(...)deg;margin-top:...px;"
       onclick="verImgAnuncio('<?php echo $imagen_dia['imagen_url']; ?>')" title="Imagen del día">
    <div class="nota-pin" style="background:#2980b9;"></div>
    <img src="<?php echo $imagen_dia['imagen_url']; ?>" alt="Imagen del día">
    <div class="nota-polaroid-caption">
      <?php echo $imagen_dia['contenido']; ?>
      <br><a href="<?php echo $imagen_dia['credito_url']; ?>" target="_blank" rel="noopener"
             style="font-size:9px;color:#999;">© <?php echo $imagen_dia['credito_texto']; ?></a>
    </div>
  </div>
  ```

## Admin (`RC/home-anuncios_admin.php`)

El panel "Nota de efemérides" (agregado en el spec anterior, no aplicado aún) se generaliza a una tabla con una fila por tipo:

```php
$auto_contenidos = tableExists('contenido_automatico')
  ? find_by_sql("SELECT * FROM contenido_automatico ORDER BY tipo ASC") : [];
$auto_labels = ['efemeride' => 'Un día como hoy', 'imagen' => 'Imagen del día'];
```

Cada fila muestra la etiqueta (`$auto_labels[$tipo] ?? $tipo`, para no romper si aparece un tipo futuro sin traducir todavía), estado Activo/Desactivado, y un link `home-anuncios_admin?auto_toggle=<?php echo $tipo; ?>` que hace `UPDATE contenido_automatico SET activo=IF(activo=1,0,1) WHERE tipo='...'`. Agregar una fuente nueva en el futuro (clima, tipo de cambio) es: 1 `INSERT` en la tabla + 1 entrada en `$auto_labels` + su función de fetch — no requiere tocar el HTML del panel.

## Manejo de errores

Igual que la efeméride: timeout de 3s por fuente, si falla se conserva lo cacheado el día anterior (o no se muestra esa nota si nunca hubo caché), reintento hasta el día siguiente. Adicional para imagen: si `image` no viene en la respuesta de Wikimedia ese día (a veces no publican una), se comporta igual que una falla — conserva la imagen anterior.
