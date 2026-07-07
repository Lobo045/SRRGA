# Módulos del Sistema — SIPIDGRC

Todos los módulos se cargan desde `RC/includes/load.php`. Cada módulo tiene su propio archivo de funciones en `RC/includes/` y sus páginas de operación (add/edit/control/view) directamente en `RC/`.

---

## Resumen de Módulos

| # | Símbolo | Archivo principal | Descripción |
|---|---|---|---|
| — | — | `0-General.php` | Gestión general: usuarios, menús, catálogos, anuncios |
| — | — | `0-Report.php` | Reportes del sistema |
| 1 | SA | `1-SA.php` | Área de Soporte / Service Area |
| 5 | Equip | `5-Equip.php` | Inventario y control de equipos |
| 6 | Digi | `6-Digi.php` | Digitalización de documentos |
| 10 | Alma | `10-Alma.php` | Almacén: recepción, formatos, reportes documentales |
| 11 | Brig | `11-Brig.php` | Brigadas de campo |
| 12 | Sum | `includes/12-Sum.php` | Suministros: catálogo, pedidos, stock, distribución, requisiciones de lugares — ver [08-MODULO-SUMINISTROS.md](08-MODULO-SUMINISTROS.md) |
| 32 | Mod-10 | `32-mod-10.php` | Inhumaciones y actas de defunción |
| — | ¤ | `¤-judgment.php` | Juzgados civiles |
| — | ♤ | `♤-Brig.php` | Brigadas especiales |
| — | Δ (Delta) | `Δ-unknown.php` + `Δ-upload-doc.php` | Oficialías / gestión documental judicial |
| — | Θ (Theta) | `Θ-unknown.php` + `Θ-upload.php` | Módulo especializado Θ |
| — | Ψ (Psi) | `Ψ-unknown.php` + `Ψ-upload.php` | Módulo especializado Ψ |
| — | Γ (Gamma) | `Γ-unknown.php` + `Γ-upload-doc.php` | Módulo especializado Γ |
| — | Π (Pi) | `Π-unknown.php` + `Π-upload-doc.php` | Módulo especializado Π |
| — | Ξ (Xi) | `Ξ-unknown.php` + `Ξ-upload-mod.php` | Módulo especializado Ξ |
| — | Ω (Omega) | `Ω-unknown.php` | Módulo especializado Ω |
| — | Λ (Lambda) | `Λ-unknown.php` + `Λ-upload.php` | Módulo especializado Λ |
| — | Σ (Sigma) | `Σ-unknown.php` + `Σ-upload-doc.php` | Módulo especializado Σ |
| — | ø | `ø-unknown.php` | Módulo especializado ø |

---

## Detalle por Módulo

### Módulo General (`0-General.php`)

Gestiona los datos de configuración y administración transversal:
- Usuarios del sistema (alta, baja, cambio de contraseña, roles)
- Menús dinámicos por rol y departamento
- Catálogos del sistema (ocupaciones, escolaridades, dependencias, lugares)
- Anuncios del dashboard (`home.php`)
- Glosario y conceptos

**Tablas relacionadas:** `users`, `user_groups`, `menus`, `anuncios`, `catalogs`

---

### Módulo de Reportes (`0-Report.php`)

Genera reportes de actividad del sistema:
- Reportes de acceso y uso por usuario
- Reportes por rango de fechas
- Exportación a PDF (dompdf) y Excel (phpspreadsheet)

---

### Módulo 1 — Soporte / Service Area (`1-SA.php`)

Administra las solicitudes y registros del área de Soporte (departamento `user_dept = '1'`).

Funciones clave:
- `find_allactivesuport($table)` — obtiene registros activos del área de soporte
- `find_us_oper($table)` — obtiene usuarios operativos del área

---

### Módulo 5 — Equipos (`5-Equip.php`)

Control de inventario de equipos de cómputo y bienes patrimoniales:
- Alta y baja de equipos
- Asignación a usuarios o áreas
- Control de mantenimiento

---

### Módulo 6 — Digitalización (`6-Digi.php`)

Gestión del proceso de digitalización de documentos físicos:
- Registro de lotes de digitalización
- Control de avance por operador
- Estadísticas de producción

---

### Módulo 10 — Almacén (`10-Alma.php`)

Módulo de mayor tamaño (~92 KB). Gestiona todo el flujo documental del almacén:
- Recepción de documentos (formatos `rc_alm_form`)
- Generación de formatos en PDF
- Reportes por fecha, oficialía, tipo de acta
- Búsqueda y control de expedientes
- Subida y descarga de archivos asociados
- Función de predicción estadística: `holtWintersForecast()` y `predecirSiguienteMes()` para proyección de volumen documental

**Tablas relacionadas:** `rc_alm_form`, `rc_alm_*`

---

### Módulo 11 — Brigadas (`11-Brig.php`)

Control de brigadas de campo del Registro Civil:
- Registro de comisiones y salidas
- Seguimiento de actas levantadas en campo
- Reportes de actividad por brigada

Función auxiliar: `find_inst_brig($table)` — devuelve dependencias habilitadas para brigadas.

---

### Módulo 12 — Suministros (`includes/12-Sum.php`)

Control de insumos de oficina: catálogo de productos, pedidos de compra, recepción, stock, distribución a lugares, y requisiciones que los lugares levantan hacia Administración. A diferencia de los demás módulos, sus páginas de operación viven directamente en `RC/12-*.php` (sin el patrón `add_/edit_/control_` genérico de la sección "Convención de Páginas" de abajo, aunque sigue la misma idea).

**Documentación completa:** [08-MODULO-SUMINISTROS.md](08-MODULO-SUMINISTROS.md)

**Tablas relacionadas:** `rc_sum_productos`, `rc_sum_pedidos`, `rc_sum_pedidos_det`, `rc_sum_recepcion`, `rc_sum_recepcion_det`, `rc_sum_stock`, `rc_sum_distribucion`, `rc_sum_distribucion_det`, `rc_sum_requisicion`, `rc_sum_requisicion_det`, `rc_sum_lugar_codigo`, `rc_sum_log`

---

### Módulo 32 — Inhumaciones (`32-mod-10.php`)

Sistema completo de gestión de actas de defunción e inhumaciones (~37 KB):
- Captura de datos del fallecido (nombre, CURP, fecha, causa)
- Datos del declarante y testigos
- Lugar de inhumación / cremación
- Generación del acta en PDF
- Búsqueda y corrección de registros
- Integración con catálogos (ocupaciones, escolaridades)

Función auxiliar: `find_capbookactive($table)` — devuelve tipos de acta activos para captura de libro.

---

### Módulos con Letras Griegas (Δ, Θ, Ψ, Γ, Π, Ξ, Ω, Λ, Σ, ø)

Estos módulos representan áreas operativas especializadas (oficialías, áreas judiciales, etc.). Cada uno sigue el mismo patrón:

- `*-unknown.php` — funciones de negocio del módulo
- `*-upload.php` o `*-upload-doc.php` — clase de subida de archivos para ese módulo

Las clases de upload siguen la convención:
```
Docs_Δ, Docs_Γ, doc_Θ, doc_Ψ, Model_Ξ, Arch (para Λ), etc.
```

---

## Convención de Páginas de Operación

Cada módulo tiene páginas de operación en la carpeta `RC/`. El patrón de nombres es:

| Archivo | Acción |
|---|---|
| `RC/0-add_[entidad].php` | Formulario de creación |
| `RC/0-edit_[entidad].php` | Formulario de edición |
| `RC/0-control_[entidad].php` | Listado / vista de control con paginación |
| `RC/0-delete_[entidad].php` | Eliminación de registro |
| `RC/0-view_[entidad].php` | Vista de detalle de un registro |

**Ejemplo para el módulo de documentos:**
```
RC/0-add_doc.php
RC/0-edit_doc.php
RC/0-control_doc.php
RC/0-delete_doc.php
RC/0-view_doc.php
```

---

## Dónde Está el SQL de Cada Módulo

Todas las consultas SQL del sistema están centralizadas en:

**[RC/includes/sql.php](../RC/includes/sql.php)** (~131 KB)

Este archivo contiene funciones PHP que envuelven las consultas SQL, organizadas por secciones correspondientes a cada módulo. Las funciones del archivo `sql.php` son las que usan las páginas de operación para leer y escribir datos.

Adicionalmente, algunos módulos grandes (`10-Alma.php`, `32-mod-10.php`) pueden contener consultas inline propias.

---

## Bootstrap del Módulo RC

`RC/includes/load.php` carga los módulos en este orden:

```
autoloader Composer
→ data_c.php
→ config.php
→ functions.php
→ session.php
→ upload.php
→ database.php ($db = new MySqli_DB())
→ bridge.php
→ x-block.php
→ paginator.php
→ 0-prueba.php / 0-Fix.php
→ 0-General.php
→ 0-Report.php
→ 1-SA.php
→ 5-Equip.php
→ 6-Digi.php
→ 10-Alma.php
→ 11-Brig.php
→ 12-Sum.php
→ 32-mod-10.php
→ ¤-judgment.php / ♤-Brig.php
→ sql.php
→ g-connect.php
→ Δ, Θ, Ψ, Γ, Π, Ξ, Ω, Λ, Σ, ø (módulos griegos + sus uploads)
→ libs/php/b_ip_data_validate.php (monitoreo de seguridad)
→ libs/php/count_v_*.php (contadores de errores/idle)
```
