# Manual de Usuario — Sistema de Suministros (Almacén)

Guía práctica para usar el módulo de Suministros: pedir, recibir, controlar existencias y entregar artículos de papelería, limpieza y consumibles a las oficialías.

> Este documento es para el día a día. Si buscas el detalle técnico (tablas, funciones, código), consulta [DOCUMENTACION-TECNICA.md — §7](DOCUMENTACION-TECNICA.md#7-módulo-12--suministros-detalle-técnico).

---

## ¿Quién hace qué?

| Si tú eres... | Tu trabajo en el sistema es... |
|---|---|
| **Administración** | Mantener el catálogo de productos, hacer los pedidos a proveedor, recibirlos, y atender las requisiciones que piden las oficialías. |
| **Almacén** | Ver qué hay disponible en existencia y entregarlo a las oficialías. |
| **Oficialía / Lugar** | Pedir lo que necesita (requisición) y consultar qué le han entregado. |

Cada quien solo ve las opciones que le corresponden a su departamento.

---

## Parte 1 — Administración

### 1.1 Catálogo de Productos

Aquí vive la lista de todo lo que se puede pedir y entregar: nombre, clave, precio, categoría y unidad.

**Para agregar un producto nuevo:**
1. Entra a **Catálogo de Productos**.
2. Botón **"Agregar Producto"**.
3. Llena nombre, clave (opcional), precio, categoría y unidad de medida.
4. Si este producto se compra por caja pero se entrega por pieza suelta (ver sección 1.6), marca la casilla correspondiente antes de guardar.
5. Guardar.

**Para editar o dar de baja un producto:** botones de lápiz (editar) y bote de basura (desactivar) en cada renglón de la tabla. Un producto desactivado deja de aparecer en pedidos y distribuciones nuevas, pero no se borra su historial.

**Categorías:** botón **"Categorías"** dentro del Catálogo. Ahí Administración puede agregar, renombrar o desactivar categorías (Papelería, Limpieza, Consumible/Otro, Tóner, o las que se necesiten). No se puede desactivar una categoría mientras tenga productos activos asignados.

### 1.2 Cargar Stock Inicial (por Excel)

Para capturar de un jalón el inventario que ya existe físicamente en el almacén, o para dar de alta muchos productos a la vez.

1. Entra a **Catálogo de Productos → Cargar Stock Inicial**.
2. Botón **"Descargar Plantilla"** si no tienes el archivo listo.
3. Llena el Excel (ver columnas abajo) y súbelo con **"Subir y Revisar"**.
4. El sistema te muestra una **vista previa**: qué productos son nuevos, cuáles ya existían (se les va a sumar la cantidad a su stock actual), y qué filas tienen errores (esas no se guardan).
5. Si todo se ve bien, botón **"Confirmar Carga"**. Si algo está mal, **"Cancelar"**, corrige el Excel y vuelve a subirlo.

**Columnas del Excel:**

| Columna | Qué va ahí |
|---|---|
| `prod_nombre` | Nombre del producto (obligatorio) |
| `prod_clave` | Clave del producto, si la tienes (opcional). Si coincide con un producto que ya existe, se actualiza ese producto en lugar de crear uno nuevo. |
| `prod_precio` | Precio unitario (obligatorio) |
| `prod_tipo` | Categoría: Papelería, Limpieza, Consumible/Otro, Tóner, etc. |
| `prod_unidad` | Unidad de compra: pieza, caja, paquete, litro… |
| `cantidad` | Cuántas piezas sueltas hay/llegaron |
| `cant_cajas` | Cuántas cajas cerradas hay/llegaron — **solo llenar si el producto ya está marcado como "doble unidad" en el catálogo** (ver 1.6); si no, déjala vacía o en 0 |
| `ped_req_folio` | Número de requisición u orden con la que se autorizó esta compra |
| `ped_req_fecha` | Fecha de esa requisición |

Cada número/fecha de requisición distinto que traiga el archivo genera su propio Pedido en el sistema — así queda registro de con qué autorización entró cada lote.

### 1.3 Hacer un Pedido nuevo

Un "Pedido" es lo que Administración solicita a proveedor.

1. Entra a **Control de Pedidos → Nuevo Pedido**.
2. Verás los productos agrupados por categoría, con casilla de selección y campo de cantidad.
3. Marca los productos que vas a pedir y su cantidad (puedes usar el buscador para encontrarlos más rápido).
4. Opcionalmente, anota el número y fecha de requisición que autoriza ese pedido.
5. Guardar. El pedido queda con estado **Pendiente**.

### 1.4 Recibir un Pedido

Cuando llega la mercancía del proveedor:

1. Entra a **Control de Pedidos → Pedidos Pendientes**.
2. Abre el pedido que llegó.
3. Captura cuánto llegó de cada producto (puede ser parcial, si faltó algo).
4. Guardar. El sistema suma automáticamente esas cantidades al stock, y el pedido cambia de estado:
   - **Parcial** — llegó menos de lo pedido.
   - **Completo** — llegó todo.

### 1.5 Control de Pedidos (historial y búsqueda)

Desde **Control de Pedidos** puedes ver todos los pedidos hechos, filtrar por estado (Pendiente / Parcial / Completo / Cancelado) y buscar por folio, descripción o número de requisición — útil para encontrar rápido, por ejemplo, "los pedidos que ya se entregaron" o "qué se metió con la requisición 34F3244".

### 1.6 Productos que se compran por caja y se entregan por pieza

Algunos productos (plumas, papel, etc.) llegan del proveedor empacados en cajas, pero Almacén los reparte pieza por pieza. Para esos productos, el sistema lleva **dos contadores separados**:

- **Cajas cerradas** — lo que llegó del proveedor y todavía no se ha abierto.
- **Piezas sueltas** — lo que ya está disponible para entregar a las oficialías.

**Cómo activarlo:** al agregar o editar el producto en el Catálogo, marca la casilla *"Se compra por caja, se reparte por pieza"* e indica cuántas piezas trae cada caja (ej. 12). Si el producto **ya tenía existencias** antes de activar esto, el sistema te deja indicar cuántas de esas unidades ya son cajas cerradas, para no perder el conteo.

**Cómo se llena en la vida diaria:**
- Cuando Administración **recibe un pedido** de un producto así, lo que llega se suma como **cajas cerradas** (porque así llegó del proveedor).
- Cuando Almacén necesita repartir piezas y no le alcanzan las piezas sueltas, usa el botón **"Abrir caja"** en Control de Stock — eso convierte 1 caja cerrada en piezas sueltas según el factor configurado (ej. 1 caja → 12 piezas).
- La distribución hacia las oficialías **siempre se hace en piezas sueltas**, nunca en cajas.

### 1.7 Requisiciones de Lugares

Las oficialías piden insumos a través de una "requisición" (ver Parte 3). Administración las atiende aquí:

1. Entra a **Control de Pedidos → Requisiciones de Lugares**.
2. Verás todas las requisiciones, con su estado, filtrables.
3. Abre una para ver el detalle (qué pidieron, cuándo lo necesitan).
4. Cambia su estado según corresponda (**En Proceso**, **Cerrada**, **Negada**, **Editada**, **Cancelada**) y agrega una nota si quieres explicarle algo a la oficialía — la nota se le muestra a ellos en su pantalla.

Importante: aprobar una requisición **no entrega nada automáticamente**. Es solo la solicitud y respuesta. Si se aprueba, Almacén tiene que crear la entrega por separado (Parte 2.2), como cualquier otra distribución.

### 1.8 Código de confirmación de cada lugar

Cada oficialía tiene un código de 8 caracteres que debe dar cuando recibe una entrega (para confirmar que sí la recibió). Si una oficialía perdió su código o necesita uno nuevo, Administración puede verlo o resetearlo desde **Códigos de Lugares**.

---

## Parte 2 — Almacén

### 2.1 Control de Stock

Muestra las existencias actuales de todos los productos, con filtro por categoría, por nombre y por estado (bajo stock / sin stock).

Para productos normales verás una sola cantidad. Para productos de doble unidad (caja/pieza, ver 1.6) verás **"X cajas cerradas"** y **"Y piezas sueltas"** por separado, más un botón **"Abrir caja"**: úsalo cuando necesites pasar una caja cerrada a piezas sueltas para poder repartirlas (por ejemplo, si te piden 5 plumas y ya no te quedan piezas sueltas, abres una caja).

### 2.2 Nueva Distribución (entregar a una oficialía)

1. Entra a **Nueva Distribución**.
2. Elige el lugar (oficialía) que va a recibir.
3. Agrega los productos y la cantidad a entregar (siempre en piezas/unidad de reparto — el sistema te muestra cuánto hay disponible).
4. Al guardar, el sistema te va a pedir el **código de 8 caracteres** de esa oficialía para confirmar la entrega. Si no lo tienes a la mano, pídeselo a quien recibe o consulta con Administración.
5. Confirmar. El stock se descuenta automáticamente.

### 2.3 Historial de Distribuciones

Lista de todas las entregas hechas, con el detalle de qué se entregó a quién y cuándo. También se puede cancelar una distribución reciente si fue un error.

---

## Parte 3 — Oficialías (Lugares)

### 3.1 Configura tu código de confirmación (una sola vez)

Antes de poder recibir entregas, cada oficialía debe configurar su código de 8 caracteres en **Mi Código de Lugar**. Guárdalo bien — te lo van a pedir cada vez que Almacén te entregue algo. Si lo pierdes, pide a Administración que te lo resetee.

### 3.2 Pedir insumos (Requisición)

1. Entra a **Mis Requisiciones → Nueva Requisición**.
2. Marca los productos que necesitas y la cantidad, agrega una descripción y la fecha para la que los necesitas.
3. Envíala. Queda en estado **Pendiente** hasta que Administración la revise.

### 3.3 Ver tus requisiciones

En **Mis Requisiciones** ves tus últimas 5 solicitudes abiertas y tus últimas 5 cerradas, con su estado actual y la nota de respuesta de Administración si la dejaron.

### 3.4 Ver lo que te han entregado

En **Mis Entregas** aparece el historial de todo lo que Almacén te ha repartido.

---

## Preguntas frecuentes

**¿Qué significan los estados de un Pedido?**
Pendiente (nada ha llegado) → Parcial (llegó parte) → Completo (llegó todo). También puede quedar Cancelado.

**¿Qué significan los estados de una Requisición?**
Pendiente → En Proceso → Cerrada (atendida) / Negada / Editada / Cancelada.

**Me equivoqué al subir el Excel de Cargar Stock Inicial, ¿ya se guardó?**
No, hasta que aprietas "Confirmar Carga" no se guarda nada. Si la vista previa se ve mal, dale "Cancelar" y vuelve a subir el archivo corregido.

**¿Por qué un producto muestra "0 piezas sueltas" pero sí tiene cajas cerradas?**
Porque todavía no se ha abierto ninguna caja. Usa el botón "Abrir caja" en Control de Stock (ver 2.1) para pasar piezas a disponibles.

**Pedí una requisición y me la aprobaron, pero no me ha llegado nada, ¿por qué?**
Que se apruebe una requisición no genera la entrega sola — Almacén todavía tiene que armar y confirmar la distribución. Si pasó tiempo, pregunta directo con Almacén o Administración.

**No tengo el código de mi oficialía para recibir una entrega, ¿qué hago?**
Pide a Administración que te lo muestre o te genere uno nuevo desde Códigos de Lugares.
