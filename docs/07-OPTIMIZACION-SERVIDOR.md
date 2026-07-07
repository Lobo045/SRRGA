# Optimización de Servidor y Propuesta de VM — SIPIDGRC

> Documento de propuesta. No se ha aplicado ningún cambio de configuración todavía — esto es la base para decidir qué hacer y en qué orden.

## Resumen Ejecutivo

El ambiente de pruebas (esta máquina) tiene XAMPP con la configuración por defecto, sin optimizar en casi ningún punto: OPcache apagado, MariaDB en modo "sistema pequeño ≤64M", sin compresión de estáticos. Producción corre en una VM con Xeon E5630 (2.53 GHz, 2010), 7.91 GB RAM y 130 GB de disco, con un objetivo de **100+ usuarios concurrentes** — una meta ambiciosa para ese hardware.

La propuesta tiene 3 frentes independientes:

1. **Configuración de software** (gratis, reversible, se puede hacer ya)
2. **Upgrade de recursos de la VM** (requiere coordinar con quien administra el host)
3. **Optimización de código** (siguiente sesión — reduce cuánta RAM/CPU necesita cada request, lo cual determina qué tan lejos llega el upgrade de hardware)

Los tres se complementan. Meter más RAM a la VM sin arreglar que cada request carga ~40 archivos PHP es gastar recursos para tapar un problema de código. Arreglar el código sin subir RAM/CPU tampoco alcanza para 100+ concurrentes en un Xeon de 2010.

---

## 1. Aclaración: MariaDB vs MySQL

En la máquina de pruebas encontré **dos motores de base de datos instalados y corriendo al mismo tiempo**:

| Servicio | Motor real | Puerto | Estado observado |
|---|---|---|---|
| `mysql` (XAMPP) | MariaDB 10.4.21 | 3306 | **Activo** — conexiones establecidas confirmadas con `netstat` |
| `MySQL80` | MySQL Server 8.0 (instalación oficial aparte) | 3307 | Corriendo, **sin conexiones activas** |

Es decir: la app usa MariaDB (lo que trae XAMPP), no el MySQL 8.0 que también está instalado. Confirmaste que en producción **solo está el motor de XAMPP** (probablemente también MariaDB) — no hay un segundo servicio compitiendo por RAM, lo cual es bueno y simplifica el presupuesto de memoria de la sección 3.

Toda la sintaxis SQL que use tu app (`mysqli_*`) es compatible entre ambos motores, así que a nivel de código no cambia nada — solo importa para saber qué archivo de configuración ajustar (`my.ini` de MariaDB, no el de MySQL 8.0).

---

## 2. Diagnóstico de Producción — Datos Conocidos vs Pendientes

| Dato | Valor | Fuente |
|---|---|---|
| CPU | Xeon E5630 @ 2.53 GHz | Dado por el usuario |
| RAM | 7.91 GB | Dado por el usuario |
| Disco | 130 GB | Dado por el usuario |
| Tipo de máquina | VM | Confirmado |
| Usuarios concurrentes objetivo | 100+ | Confirmado |
| vCPUs asignados a la VM | **Desconocido** | Pendiente — ver acción abajo |
| Tipo de disco (SSD/HDD) | **Desconocido** | Pendiente — ver acción abajo |
| ¿Contención con otras VMs en el mismo host? | **Desconocido** | Pendiente |

**Acciones para confirmar en producción** (no requieren downtime):
```powershell
# Núcleos/hilos asignados a la VM
Get-CimInstance Win32_Processor | Select Name, NumberOfCores, NumberOfLogicalProcessors

# Tipo de disco
Get-PhysicalDisk | Select FriendlyName, MediaType

# RAM real disponible vs asignada
Get-CimInstance Win32_OperatingSystem | Select TotalVisibleMemorySize, FreePhysicalMemory
```
El dato de vCPUs es el más importante de los tres: un Xeon E5630 físico tiene 4 núcleos/8 hilos, pero en una VM te pueden haber asignado solo 1-2 vCPUs — eso cambia por completo cuántos hilos de Apache tiene sentido correr en paralelo.

---

## 3. Propuesta de Cambios a la Máquina Virtual (Hardware)

### 3.1 RAM — de 7.91 GB a mínimo 16 GB (ideal 24-32 GB)

Con 100+ usuarios concurrentes, el presupuesto actual de 7.91 GB no alcanza con margen de seguridad:

| Componente | Con 7.91 GB (actual) | Con 16 GB (propuesto) |
|---|---|---|
| SO Windows + overhead de hipervisor | ~1.5 GB | ~1.5 GB |
| MariaDB (buffer pool + overhead de conexiones) | ~1.8-2 GB (ajustado, ver §4.2) | ~4 GB |
| Apache + PHP (hilos concurrentes) | ~3.5-4 GB — **sin margen para picos** | ~9-10 GB |
| Margen de seguridad para picos | ~0.5 GB — insuficiente | ~1-1.5 GB |

Con 7.91 GB, cualquier pico de tráfico por encima del promedio empuja a Windows a usar el archivo de paginación (swap en disco), y ahí el rendimiento se cae en picada — un HDD/VM en swap es 10-100x más lento que RAM. 16 GB da colchón real; si el presupuesto lo permite, 24-32 GB elimina la preocupación por completo y deja espacio para crecimiento.

### 3.2 vCPU — mínimo 4-8 núcleos dedicados

El Xeon E5630 es de 2010, con rendimiento por núcleo bajo comparado a CPUs modernas (aprox. 1/3 del rendimiento por hilo de un CPU actual de gama media). Para 100+ concurrentes, cada request de PHP compite por tiempo de CPU — con pocos vCPUs, aunque haya RAM de sobra, las peticiones se hacen fila.

- Si hoy tienes 2 vCPUs o menos: **es la prioridad #1 antes que la RAM**, ninguna cantidad de tuning de config lo compensa.
- Objetivo razonable: 4 vCPUs mínimo, 8 si el host lo permite.

### 3.3 Disco — confirmar SSD y separar volúmenes

- Si el disco es HDD mecánico, es probable que sea el cuello de botella real bajo carga (más que la CPU), porque MariaDB con `innodb_flush_log_at_trx_commit=1` hace fsync por cada transacción. **Migrar a SSD es de las mejoras de mayor impacto disponibles**, si no lo es ya.
- 130 GB es suficiente para la app hoy (en pruebas: htdocs completo pesa ~1.1 GB de código + ~600 MB de videos/uploads + ~460 MB de datos de MariaDB), pero no deja mucho margen para crecimiento de `uploads/`, `videos/`, logs y backups. Si vas a mantener backups locales de la BD, considera 200+ GB o un volumen aparte para backups.
- Si es viable en tu proveedor de VM: **separar el volumen de datos de MariaDB (`datadir`) del volumen del sitio web** (`htdocs`) en discos virtuales distintos. Así una ráfaga de subida de archivos (`uploads/videos`) no compite por I/O con las escrituras de la base de datos.

### 3.4 Verificar contención del host

Por ser VM, pídele a quien administra el hypervisor un vistazo rápido a "CPU ready time" o "steal time" de esta VM. Si el host está sobre-asignado (muchas VMs peleando por el mismo CPU físico), ningún tuning de XAMPP lo arregla — el síntoma sería lentitud intermitente sin relación clara con tu propio tráfico.

---

## 4. Configuración de Software — Valores a Fondo

### 4.1 PHP / OPcache

Medí el tamaño real del código para justificar los valores (no son números al aire):

| Métrica | Valor medido |
|---|---|
| Archivos `.php` de la app (sin vendor) | 1,132 archivos / 1.9 MB |
| Archivos `.php` de vendor (Composer) | 2,217 archivos / 1.5 MB |
| **Total** | **3,349 archivos / ~3.4 MB de código fuente** |

El bytecode compilado que OPcache guarda en memoria suele pesar 3-6x el tamaño del código fuente (por las estructuras internas del compilador), es decir, este proyecto completo en bytecode pesa un estimado de **10-20 MB**. Por eso:

```ini
zend_extension=php_opcache.dll     ; falta esta línea — sin ella, nada de lo de abajo hace efecto
[opcache]
opcache.enable=1
opcache.memory_consumption=192     ; ~10-19x más que lo que el proyecto necesita hoy — sobra para crecer años
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=10000 ; ya cubre los 3,349 archivos actuales con margen amplio, no hace falta subirlo
opcache.validate_timestamps=1      ; en pruebas, deja detectar cambios de archivo sin reiniciar Apache
opcache.revalidate_freq=2          ; revisa cambios cada 2s, balance entre detectar cambios y no perder el beneficio del cache
realpath_cache_size=4096K          ; reduce llamadas a stat() del disco — relevante por los ~40 require_once por request
realpath_cache_ttl=600
zlib.output_compression=On         ; hoy está en Off
```

**Para producción**, una vez que el código esté estable y no cambie en caliente, considera `opcache.validate_timestamps=0` — evita que PHP revise timestamps de archivo en cada request (otro ahorro), pero **requiere reiniciar Apache/PHP manualmente después de cada deploy**, porque si no, PHP seguirá sirviendo el código viejo desde cache. Por ahora, con `validate_timestamps=1` es más seguro mientras siguen ajustando cosas.

### 4.2 MariaDB (`my.ini`)

**Buffer pool — el cálculo detrás del número:**

El buffer pool cachea en RAM las páginas de datos e índices que MariaDB usaría del disco. La regla clásica de "50-80% de la RAM" asume que MariaDB es el único proceso importante en la máquina — no es tu caso, porque Apache/PHP compiten por la misma RAM. Con 100+ concurrentes:

- Producción (7.91 GB total, ~6.4 GB disponibles después del SO): **1.5-2 GB** de buffer pool, dejando el resto para los hilos de Apache/PHP que son el recurso más disputado bajo tu nivel de concurrencia.
- Si suben a 16 GB (§3.1): **3-4 GB** de buffer pool es cómodo.
- Máquina de pruebas (15.8 GB): puede permitirse **4 GB** sin apretar nada más.

```ini
innodb_buffer_pool_size=1536M      ; producción actual (7.91GB) — hoy: 16M
# innodb_buffer_pool_size=3072M    ; producción si suben a 16GB
# innodb_buffer_pool_size=4096M    ; máquina de pruebas
innodb_log_file_size=256M          ; hoy: 5M — OJO: requiere apagar MariaDB limpio y borrar ib_logfile0/ib_logfile1 antes de subir el servicio con el valor nuevo, si no arranca con error
```

**`max_connections` — el cálculo de memoria por conexión:**

Cada conexión reserva memoria para buffers de ordenamiento/lectura (no todo de golpe, pero hay que presupuestar el peor caso):

```
sort_buffer_size (512K) + read_buffer_size (256K) + read_rnd_buffer_size (512K)
+ net_buffer_length (8K) + overhead de hilo (~256K) ≈ ~1.5 MB por conexión
```

Con el default de MariaDB (`max_connections=151`) y 100+ usuarios concurrentes, estás casi en el límite — si hay un pico, empiezas a rechazar conexiones. Subirlo a 200 cuesta, en el peor caso, ~300 MB adicionales (200 × 1.5 MB), que ya está contemplado en el presupuesto de §3.1:

```ini
max_connections=200
thread_cache_size=16          ; hoy sin definir — evita crear/destruir hilos de MariaDB en cada conexión nueva
table_open_cache=1000         ; hoy sin definir — evita reabrir archivos de tabla constantemente
```

**No actives el query cache** aunque MariaDB 10.4 lo soporte. Con 100+ conexiones concurrentes, el mutex global del query cache genera más espera de la que ahorra en lecturas — es una optimización que solo funciona bien con baja concurrencia (es contraintuitivo, pero está bien documentado en el propio manual de MySQL/MariaDB).

### 4.3 Apache (`httpd.conf` / `httpd-mpm.conf`)

**Módulos que faltan** (no consumen RAM relevante, es puro beneficio):
```
LoadModule filter_module modules/mod_filter.so
LoadModule deflate_module modules/mod_deflate.so
LoadModule expires_module modules/mod_expires.so
```
Con estos + una regla de `ExpiresByType` para `RC/videos` y `RC/uploads`, dejas de reenviar los mismos archivos pesados en cada visita.

**`ThreadsPerChild` (hoy: 150) — no lo toques todavía.** Esto depende directamente de cuánta RAM consume cada request de PHP en ejecución, y eso hoy está inflado por los ~40 `require_once` de `load.php` (ver hallazgo en la conversación anterior). Subir hilos sin resolver eso primero significa más peticiones simultáneas consumiendo más RAM cada una — es la manera más rápida de quedarte sin memoria. Orden correcto:

1. Activar OPcache (§4.1)
2. Medir cuánta RAM usa un hilo de Apache bajo carga real (Administrador de tareas → por proceso `httpd.exe`, o `memory_get_peak_usage()` en el código)
3. Con ese número real, calculamos `ThreadsPerChild` = RAM disponible para Apache ÷ RAM por request

**KeepAlive:** hoy está en los valores por defecto de Apache (no hay líneas explícitas en `httpd.conf`). Con 100+ concurrentes, vale la pena fijar explícitamente:
```ini
KeepAlive On
MaxKeepAliveRequests 100
KeepAliveTimeout 3        ; bajo, para no tener hilos ocupados esperando al cliente sin necesidad
```

---

## 5. Plan de Implementación por Fases

| Fase | Qué | Costo | Cuándo |
|---|---|---|---|
| **1. Configuración** | OPcache, MariaDB, mod_deflate/expires (§4) | $0, reversible | Ahora — se puede probar primero en la máquina de pruebas |
| **2. Upgrade de VM** | RAM a 16GB+, confirmar/subir vCPUs, confirmar SSD (§3) | Depende del proveedor de hosting/VM | Coordinar con quien administra el host |
| **3. Código** | Reducir el costo por request de `load.php`, conexión a BD sin pool (mencionado en la conversación anterior) | $0, pero requiere pruebas | Siguiente sesión |
| **4. Versiones** (diferido, decisión tuya) | PHP 7.4 → 8.x, MariaDB 10.4 → más reciente | Riesgo de compatibilidad a evaluar | Más adelante, no ahora |

La Fase 1 y la Fase 3 se pueden probar primero aquí en pruebas, medir el efecto (§6), y solo entonces pedir el upgrade de Fase 2 con datos concretos de cuánta RAM/CPU se necesita — es más fácil justificar "necesitamos 16GB porque medimos X" que pedirlo a ciegas.

---

## 6. Cómo Medir el Antes/Después

Antes de aplicar cambios, vale la pena anotar una línea base:

- **OPcache:** `opcache_get_status()` desde un script PHP — muestra hits/misses y memoria usada.
- **MariaDB:** `SHOW ENGINE INNODB STATUS` y `SHOW GLOBAL STATUS LIKE 'Innodb_buffer_pool_read%'` — el ratio de `Innodb_buffer_pool_reads` (lee de disco) vs `Innodb_buffer_pool_read_requests` (lee de memoria) dice si el buffer pool ya es suficiente o sigue quedando corto.
- **Apache:** activar `mod_status` (`LoadModule status_module` ya está cargado) en una ruta protegida, para ver hilos activos/ocupados en tiempo real bajo carga.

---

## 7. Pendientes de tu Parte

- [ ] Correr los 3 comandos de la §2 en la VM de producción (vCPUs, tipo de disco, RAM real)
- [ ] Confirmar con quien administra el host si hay contención de CPU (steal/ready time)
- [ ] Decidir presupuesto para el upgrade de RAM/vCPU de la VM (§3)
- [ ] Autorizar cuándo probamos Fase 1 (config) en la máquina de pruebas
