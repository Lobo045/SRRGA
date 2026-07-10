<?php

// ============================================================
// CATEGORÍAS DE PRODUCTO
// ============================================================

function sum_all_categorias() {
  global $db;
  $sql = "SELECT * FROM rc_sum_categorias WHERE active='1' ORDER BY id ASC";
  return find_by_sql($sql);
}

function sum_find_categoria($id) {
  global $db;
  $id  = (int)$id;
  $sql = "SELECT * FROM rc_sum_categorias WHERE id='{$id}' LIMIT 1";
  $r   = find_by_sql($sql);
  return $r ? $r[0] : null;
}

function sum_add_categoria($nombre, $color, $useradd) {
  global $db;
  $nombre  = $db->escape($nombre);
  $color   = $db->escape($color);
  $useradd = (int)$useradd;
  $date    = make_date();
  $sql = "INSERT INTO rc_sum_categorias (cat_nombre, cat_color, us_add, first_mov, last_mov)
          VALUES ('{$nombre}', '{$color}', '{$useradd}', '{$date}', '{$date}')";
  $db->query($sql);
  return $db->insert_id();
}

function sum_update_categoria($id, $nombre, $color, $useradd) {
  global $db;
  $id      = (int)$id;
  $nombre  = $db->escape($nombre);
  $color   = $db->escape($color);
  $useradd = (int)$useradd;
  $date    = make_date();
  $sql = "UPDATE rc_sum_categorias
          SET cat_nombre='{$nombre}', cat_color='{$color}', us_mod='{$useradd}', last_mov='{$date}'
          WHERE id='{$id}'";
  $db->query($sql);
  return $db->affected_rows() === 1;
}

function sum_categoria_en_uso($id) {
  global $db;
  $id = (int)$id;
  $r  = $db->fetch_assoc($db->query(
    "SELECT COUNT(*) AS c FROM rc_sum_productos WHERE prod_tipo='{$id}' AND active='1'"
  ));
  return $r ? (int)$r['c'] : 0;
}

function sum_deactivate_categoria($id) {
  global $db;
  $id = (int)$id;
  if (sum_categoria_en_uso($id) > 0) return false;
  $date = make_date();
  $db->query("UPDATE rc_sum_categorias SET active='0', last_mov='{$date}' WHERE id='{$id}'");
  return $db->affected_rows() === 1;
}

// ============================================================
// CATÁLOGO DE PRODUCTOS
// ============================================================

function sum_all_productos() {
  global $db;
  $sql = "SELECT * FROM rc_sum_productos WHERE active='1' ORDER BY prod_tipo ASC, prod_nombre ASC";
  return find_by_sql($sql);
}

function sum_find_producto($id) {
  global $db;
  $id  = (int)$id;
  $sql = "SELECT * FROM rc_sum_productos WHERE id='{$id}' AND active='1' LIMIT 1";
  $r   = find_by_sql($sql);
  return $r ? $r[0] : null;
}

function sum_find_producto_by_clave($clave) {
  global $db;
  $clave = trim($clave);
  if ($clave === '') return null;
  $clave = $db->escape($clave);
  $sql = "SELECT * FROM rc_sum_productos WHERE prod_clave='{$clave}' AND active='1' LIMIT 1";
  $r   = find_by_sql($sql);
  return $r ? $r[0] : null;
}

function sum_add_producto($nombre, $clave, $precio, $desc, $tipo, $unidad, $useradd, $piezas_caja = null, $unidad_pieza = null) {
  global $db;
  $nombre   = $db->escape($nombre);
  $clave    = $db->escape($clave);
  $precio   = (float)$precio;
  $desc     = $db->escape($desc);
  $tipo     = (int)$tipo;
  $unidad   = $db->escape($unidad);
  $useradd  = (int)$useradd;
  $date     = make_date();
  $piezas_caja_sql  = ($piezas_caja !== null && (int)$piezas_caja > 1) ? (int)$piezas_caja : 'NULL';
  $unidad_pieza_sql = ($piezas_caja_sql !== 'NULL' && $unidad_pieza) ? "'" . $db->escape($unidad_pieza) . "'" : 'NULL';
  $sql = "INSERT INTO rc_sum_productos (prod_nombre, prod_clave, prod_precio, prod_desc, prod_tipo, prod_unidad, prod_piezas_caja, prod_unidad_pieza, us_add, first_mov, last_mov)
          VALUES ('{$nombre}', '{$clave}', '{$precio}', '{$desc}', '{$tipo}', '{$unidad}', {$piezas_caja_sql}, {$unidad_pieza_sql}, '{$useradd}', '{$date}', '{$date}')";
  $db->query($sql);
  return $db->insert_id();
}

// $piezas_caja/$unidad_pieza usan `false` (default) como "no tocar estos campos" —
// necesario porque la carga masiva por Excel actualiza el resto del producto sin
// saber nada de doble-unidad, y no debe borrar una configuración ya hecha en el catálogo.
// Pasar `null` explícito sí borra la configuración de doble-unidad (desmarcar el checkbox).
function sum_update_producto($id, $nombre, $clave, $precio, $desc, $tipo, $unidad, $useradd, $piezas_caja = false, $unidad_pieza = false) {
  global $db;
  $id      = (int)$id;
  $nombre  = $db->escape($nombre);
  $clave   = $db->escape($clave);
  $precio  = (float)$precio;
  $desc    = $db->escape($desc);
  $tipo    = (int)$tipo;
  $unidad  = $db->escape($unidad);
  $useradd = (int)$useradd;
  $date    = make_date();

  $set_extra = '';
  if ($piezas_caja !== false) {
    $piezas_caja_sql  = ($piezas_caja !== null && (int)$piezas_caja > 1) ? (int)$piezas_caja : 'NULL';
    $unidad_pieza_sql = ($piezas_caja_sql !== 'NULL' && $unidad_pieza) ? "'" . $db->escape($unidad_pieza) . "'" : 'NULL';
    $set_extra = ", prod_piezas_caja={$piezas_caja_sql}, prod_unidad_pieza={$unidad_pieza_sql}";
  }

  $sql = "UPDATE rc_sum_productos
          SET prod_nombre='{$nombre}', prod_clave='{$clave}', prod_precio='{$precio}', prod_desc='{$desc}', prod_tipo='{$tipo}',
              prod_unidad='{$unidad}'{$set_extra},
              us_mod='{$useradd}', last_mov='{$date}'
          WHERE id='{$id}'";
  $db->query($sql);
  return $db->affected_rows() === 1;
}

function sum_deactivate_producto($id) {
  global $db;
  $id   = (int)$id;
  $date = make_date();
  $sql  = "UPDATE rc_sum_productos SET active='0', last_mov='{$date}' WHERE id='{$id}'";
  $db->query($sql);
  return $db->affected_rows() === 1;
}

function get_prod_by_id($id) {
  global $db;
  $id  = (int)$id;
  $sql = "SELECT * FROM rc_sum_productos WHERE id = '{$id}' LIMIT 1";
  $r   = find_by_sql($sql);
  return $r ? $r[0] : null;
}

// ============================================================
// PEDIDOS
// ============================================================

function sum_all_pedidos() {
  global $db;
  $sql = "SELECT p.*, CONCAT_WS(' ', u.name, u.ap_pat, u.ap_mat) AS user_name
          FROM rc_sum_pedidos p
          LEFT JOIN users u ON u.id = p.us_add
          WHERE p.active='1'
          ORDER BY p.first_mov DESC";
  return find_by_sql($sql);
}

function sum_pedidos_where_filtro($estado, $buscar) {
  global $db;
  $where = ["p.active='1'"];
  if ($estado !== '') {
    $estado = (int)$estado;
    $where[] = "p.ped_estado='{$estado}'";
  }
  if ($buscar !== '') {
    $buscar = $db->escape($buscar);
    $where[] = "(p.ped_folio LIKE '%{$buscar}%' OR p.ped_desc LIKE '%{$buscar}%' OR p.ped_req_folio LIKE '%{$buscar}%')";
  }
  return implode(' AND ', $where);
}

function sum_pedidos_filtrado_total($estado, $buscar) {
  global $db;
  $where_sql = sum_pedidos_where_filtro($estado, $buscar);
  $sql = "SELECT COUNT(*) AS total FROM rc_sum_pedidos p WHERE {$where_sql}";
  $r = find_by_sql($sql);
  return $r ? (int)$r[0]['total'] : 0;
}

function sum_pedidos_filtrado($estado, $buscar, $limit, $offset) {
  global $db;
  $where_sql = sum_pedidos_where_filtro($estado, $buscar);
  $limit     = (int)$limit;
  $offset    = (int)$offset;
  $sql = "SELECT p.*, CONCAT_WS(' ', u.name, u.ap_pat, u.ap_mat) AS user_name
          FROM rc_sum_pedidos p
          LEFT JOIN users u ON u.id = p.us_add
          WHERE {$where_sql}
          ORDER BY p.first_mov DESC
          LIMIT {$limit} OFFSET {$offset}";
  return find_by_sql($sql);
}

function sum_find_pedido($id) {
  global $db;
  $id  = (int)$id;
  $sql = "SELECT p.*, CONCAT_WS(' ', u.name, u.ap_pat, u.ap_mat) AS user_name
          FROM rc_sum_pedidos p
          LEFT JOIN users u ON u.id = p.us_add
          WHERE p.id='{$id}' AND p.active='1' LIMIT 1";
  $r   = find_by_sql($sql);
  return $r ? $r[0] : null;
}

function sum_pedido_det($ped_id) {
  global $db;
  $ped_id = (int)$ped_id;
  $sql    = "SELECT d.*, p.prod_nombre, p.prod_unidad, p.prod_tipo
             FROM rc_sum_pedidos_det d
             LEFT JOIN rc_sum_productos p ON p.id = d.prod_id
             WHERE d.ped_id='{$ped_id}' AND d.active='1'
             ORDER BY p.prod_tipo ASC, p.prod_nombre ASC";
  return find_by_sql($sql);
}

function sum_add_pedido($desc, $folio, $useradd, $req_folio = null, $req_fecha = null) {
  global $db;
  $desc      = $db->escape($desc);
  $folio     = $db->escape($folio);
  $useradd   = (int)$useradd;
  $req_folio = trim((string)$req_folio);
  $req_folio_sql = $req_folio !== '' ? "'" . $db->escape($req_folio) . "'" : 'NULL';
  $req_fecha_sql = $req_fecha ? "'" . $db->escape($req_fecha) . "'" : 'NULL';
  $date      = make_date();
  $sql = "INSERT INTO rc_sum_pedidos (ped_folio, ped_desc, ped_req_folio, ped_req_fecha, ped_estado, us_add, first_mov, last_mov)
          VALUES ('{$folio}', '{$desc}', {$req_folio_sql}, {$req_fecha_sql}, '1', '{$useradd}', '{$date}', '{$date}')";
  $db->query($sql);
  return $db->insert_id();
}

function sum_add_pedido_det($ped_id, $prod_id, $cant_sol) {
  global $db;
  $ped_id   = (int)$ped_id;
  $prod_id  = (int)$prod_id;
  $cant_sol = (int)$cant_sol;
  $date     = make_date();
  $sql = "INSERT INTO rc_sum_pedidos_det (ped_id, prod_id, cant_sol, first_mov, last_mov)
          VALUES ('{$ped_id}', '{$prod_id}', '{$cant_sol}', '{$date}', '{$date}')";
  $db->query($sql);
  return $db->affected_rows() === 1;
}

function sum_add_pedido_det_recibido($ped_id, $prod_id, $cantidad) {
  global $db;
  $ped_id   = (int)$ped_id;
  $prod_id  = (int)$prod_id;
  $cantidad = (int)$cantidad;
  $date     = make_date();
  $sql = "INSERT INTO rc_sum_pedidos_det (ped_id, prod_id, cant_sol, cant_rec, first_mov, last_mov)
          VALUES ('{$ped_id}', '{$prod_id}', '{$cantidad}', '{$cantidad}', '{$date}', '{$date}')";
  $db->query($sql);
  return $db->affected_rows() === 1;
}

function sum_cancel_pedido($id, $useradd) {
  global $db;
  $id      = (int)$id;
  $useradd = (int)$useradd;
  $date    = make_date();
  $sql = "UPDATE rc_sum_pedidos
          SET ped_estado='4', us_mod='{$useradd}', last_mov='{$date}'
          WHERE id='{$id}' AND ped_estado IN ('1','2')";
  $db->query($sql);
  return $db->affected_rows() === 1;
}

function sum_pedidos_pendientes() {
  global $db;
  $sql = "SELECT p.*, CONCAT_WS(' ', u.name, u.ap_pat, u.ap_mat) AS user_name
          FROM rc_sum_pedidos p
          LEFT JOIN users u ON u.id = p.us_add
          WHERE p.active='1' AND p.ped_estado IN ('1','2')
          ORDER BY p.first_mov ASC";
  return find_by_sql($sql);
}

// ============================================================
// RECEPCIÓN
// ============================================================

function sum_add_recepcion($ped_id, $obs, $estado, $useradd) {
  global $db;
  $ped_id  = (int)$ped_id;
  $obs     = $db->escape($obs);
  $estado  = (int)$estado;
  $useradd = (int)$useradd;
  $date    = make_date();
  $sql = "INSERT INTO rc_sum_recepcion (rec_ped_id, rec_obs, rec_estado, us_add, first_mov, last_mov)
          VALUES ('{$ped_id}', '{$obs}', '{$estado}', '{$useradd}', '{$date}', '{$date}')";
  $db->query($sql);
  return $db->insert_id();
}

function sum_add_recepcion_det($rec_id, $prod_id, $ped_det_id, $cant_rec, $cant_sol) {
  global $db;
  $rec_id     = (int)$rec_id;
  $prod_id    = (int)$prod_id;
  $ped_det_id = (int)$ped_det_id;
  $cant_rec   = (int)$cant_rec;
  $cant_sol   = (int)$cant_sol;
  $disc       = ($cant_rec !== $cant_sol) ? 1 : 0;
  $date       = make_date();
  $sql = "INSERT INTO rc_sum_recepcion_det (rec_id, prod_id, ped_det_id, cant_rec, cant_sol, discrepancia, first_mov)
          VALUES ('{$rec_id}', '{$prod_id}', '{$ped_det_id}', '{$cant_rec}', '{$cant_sol}', '{$disc}', '{$date}')";
  $db->query($sql);
  return $db->affected_rows() === 1;
}

// Recepción de un pedido: la cantidad llega en unidad de compra (ej. caja).
// Si el producto es doble-unidad, esas cajas se suman a cant_cajas (cerradas);
// si no, se suman a cantidad como siempre (comportamiento sin cambios).
function sum_update_stock_add($prod_id, $cantidad) {
  global $db;
  $prod_id  = (int)$prod_id;
  $cantidad = (int)$cantidad;

  $producto = sum_find_producto($prod_id);
  $es_doble_unidad = $producto && (int)$producto['prod_piezas_caja'] > 1;

  if ($es_doble_unidad) {
    return sum_update_stock_add_full($prod_id, 0, $cantidad);
  }
  return sum_update_stock_add_full($prod_id, $cantidad, 0);
}

// Usada por Carga de Stock Inicial (Excel): el archivo ya trae los dos números
// clasificados (piezas sueltas y cajas cerradas), sin ninguna conversión/ruteo.
function sum_update_stock_add_full($prod_id, $cant_piezas, $cant_cajas) {
  global $db;
  $prod_id     = (int)$prod_id;
  $cant_piezas = (int)$cant_piezas;
  $cant_cajas  = (int)$cant_cajas;
  $date        = make_date();
  $sql = "INSERT INTO rc_sum_stock (prod_id, cantidad, cant_cajas, last_entry, last_mov)
          VALUES ('{$prod_id}', '{$cant_piezas}', '{$cant_cajas}', '{$date}', '{$date}')
          ON DUPLICATE KEY UPDATE
            cantidad   = cantidad + '{$cant_piezas}',
            cant_cajas = cant_cajas + '{$cant_cajas}',
            last_entry = '{$date}',
            last_mov   = '{$date}'";
  $db->query($sql);
  return $db->affected_rows() >= 1;
}

// Abrir 1 caja cerrada: la pasa a piezas sueltas según el factor de conversión del producto.
function sum_abrir_caja($prod_id, $useradd) {
  global $db;
  $prod_id = (int)$prod_id;

  $producto = sum_find_producto($prod_id);
  if (!$producto || (int)$producto['prod_piezas_caja'] <= 1) return false;

  $piezas_caja = (int)$producto['prod_piezas_caja'];
  $date        = make_date();
  $db->query(
    "UPDATE rc_sum_stock
     SET cant_cajas = cant_cajas - 1, cantidad = cantidad + '{$piezas_caja}', last_mov='{$date}'
     WHERE prod_id='{$prod_id}' AND cant_cajas >= 1"
  );
  return $db->affected_rows() === 1;
}

// Migración manual de una sola vez: al activar doble-unidad en un producto que ya
// tenía stock, reclasifica parte de las piezas sueltas existentes como cajas cerradas.
function sum_migrar_stock_a_cajas($prod_id, $cajas_iniciales, $piezas_caja) {
  global $db;
  $prod_id         = (int)$prod_id;
  $cajas_iniciales = (int)$cajas_iniciales;
  $piezas_caja     = (int)$piezas_caja;
  if ($cajas_iniciales <= 0 || $piezas_caja <= 1) return true;

  $piezas_a_mover = $cajas_iniciales * $piezas_caja;
  $date           = make_date();
  $db->query(
    "UPDATE rc_sum_stock
     SET cantidad = cantidad - '{$piezas_a_mover}', cant_cajas = cant_cajas + '{$cajas_iniciales}', last_mov='{$date}'
     WHERE prod_id='{$prod_id}' AND cantidad >= '{$piezas_a_mover}'"
  );
  return $db->affected_rows() === 1;
}

function sum_update_pedido_det_cant_rec($ped_det_id, $cant_adicional) {
  global $db;
  $ped_det_id   = (int)$ped_det_id;
  $cant_adicional = (int)$cant_adicional;
  $date         = make_date();
  $sql = "UPDATE rc_sum_pedidos_det
          SET cant_rec = cant_rec + '{$cant_adicional}', last_mov = '{$date}'
          WHERE id = '{$ped_det_id}'";
  $db->query($sql);
  return $db->affected_rows() === 1;
}

function sum_update_pedido_estado($ped_id) {
  global $db;
  $ped_id = (int)$ped_id;
  $r = $db->fetch_assoc($db->query(
    "SELECT SUM(cant_sol) AS total_sol, SUM(cant_rec) AS total_rec
     FROM rc_sum_pedidos_det
     WHERE ped_id='{$ped_id}' AND active='1'"
  ));
  $sol = (int)$r['total_sol'];
  $rec = (int)$r['total_rec'];
  $estado = ($rec >= $sol) ? 3 : 2;
  $date   = make_date();
  $db->query("UPDATE rc_sum_pedidos SET ped_estado='{$estado}', last_mov='{$date}' WHERE id='{$ped_id}'");
}

function sum_recepciones_by_pedido($ped_id) {
  global $db;
  $ped_id = (int)$ped_id;
  $sql = "SELECT r.*, CONCAT_WS(' ', u.name, u.ap_pat, u.ap_mat) AS user_name
          FROM rc_sum_recepcion r
          LEFT JOIN users u ON u.id = r.us_add
          WHERE r.rec_ped_id='{$ped_id}' AND r.active='1'
          ORDER BY r.first_mov DESC";
  return find_by_sql($sql);
}

function sum_recepcion_det($rec_id) {
  global $db;
  $rec_id = (int)$rec_id;
  $sql = "SELECT rd.*, p.prod_nombre, p.prod_unidad, p.prod_tipo
          FROM rc_sum_recepcion_det rd
          LEFT JOIN rc_sum_productos p ON p.id = rd.prod_id
          WHERE rd.rec_id='{$rec_id}' AND rd.active='1'
          ORDER BY p.prod_nombre ASC";
  return find_by_sql($sql);
}

// ============================================================
// STOCK
// ============================================================

function sum_all_stock() {
  global $db;
  $sql = "SELECT s.*, p.prod_nombre, p.prod_tipo, p.prod_unidad, p.prod_piezas_caja, p.prod_unidad_pieza
          FROM rc_sum_stock s
          LEFT JOIN rc_sum_productos p ON p.id = s.prod_id
          WHERE p.active='1'
          ORDER BY p.prod_tipo ASC, p.prod_nombre ASC";
  return find_by_sql($sql);
}

function sum_stock_by_producto($prod_id) {
  global $db;
  $prod_id = (int)$prod_id;
  $r = $db->fetch_assoc($db->query(
    "SELECT cantidad FROM rc_sum_stock WHERE prod_id='{$prod_id}' LIMIT 1"
  ));
  return $r ? (int)$r['cantidad'] : 0;
}

// Cantidad total "equivalente en piezas": en productos doble-unidad suma también
// las cajas cerradas convertidas (cant_cajas * prod_piezas_caja); en productos de
// unidad única es simplemente cantidad (cant_cajas siempre es 0 para esos).
function sum_stock_total_equivalente_sql() {
  return "(s.cantidad + s.cant_cajas * IFNULL(p.prod_piezas_caja, 0))";
}

function sum_stock_resumen() {
  global $db;
  $total_eq = sum_stock_total_equivalente_sql();
  $sql = "SELECT
            COUNT(*) AS total,
            SUM(CASE WHEN {$total_eq} = 0 THEN 1 ELSE 0 END) AS sin_stock,
            SUM(CASE WHEN {$total_eq} > 0 AND {$total_eq} <= 5 THEN 1 ELSE 0 END) AS bajo_stock
          FROM rc_sum_stock s
          LEFT JOIN rc_sum_productos p ON p.id = s.prod_id
          WHERE p.active='1'";
  $r = find_by_sql($sql);
  return $r ? $r[0] : ['total' => 0, 'sin_stock' => 0, 'bajo_stock' => 0];
}

function sum_stock_where_filtro($tipo, $buscar, $estado) {
  global $db;
  $where = ["p.active='1'"];
  if ($tipo !== '') {
    $tipo = (int)$tipo;
    $where[] = "p.prod_tipo='{$tipo}'";
  }
  if ($buscar !== '') {
    $buscar = $db->escape($buscar);
    $where[] = "p.prod_nombre LIKE '%{$buscar}%'";
  }
  $total_eq = sum_stock_total_equivalente_sql();
  if ($estado === 'bajo') {
    $where[] = "{$total_eq} > 0 AND {$total_eq} <= 5";
  } elseif ($estado === 'sin') {
    $where[] = "{$total_eq} = 0";
  }
  return implode(' AND ', $where);
}

function sum_stock_filtrado_total($tipo, $buscar, $estado) {
  global $db;
  $where_sql = sum_stock_where_filtro($tipo, $buscar, $estado);
  $sql = "SELECT COUNT(*) AS total
          FROM rc_sum_stock s
          LEFT JOIN rc_sum_productos p ON p.id = s.prod_id
          WHERE {$where_sql}";
  $r = find_by_sql($sql);
  return $r ? (int)$r[0]['total'] : 0;
}

function sum_stock_filtrado($tipo, $buscar, $estado, $limit, $offset) {
  global $db;
  $where_sql = sum_stock_where_filtro($tipo, $buscar, $estado);
  $limit     = (int)$limit;
  $offset    = (int)$offset;
  $sql = "SELECT s.*, p.prod_nombre, p.prod_clave, p.prod_tipo, p.prod_unidad, p.prod_piezas_caja, p.prod_unidad_pieza
          FROM rc_sum_stock s
          LEFT JOIN rc_sum_productos p ON p.id = s.prod_id
          WHERE {$where_sql}
          ORDER BY p.prod_tipo ASC, p.prod_nombre ASC
          LIMIT {$limit} OFFSET {$offset}";
  return find_by_sql($sql);
}

// ============================================================
// DISTRIBUCIÓN
// ============================================================

function sum_all_distribuciones() {
  global $db;
  $sql = "SELECT d.*, p.place AS lugar_nombre, CONCAT_WS(' ', u.name, u.ap_pat, u.ap_mat) AS user_name
          FROM rc_sum_distribucion d
          LEFT JOIN places p ON p.id = d.dist_lugar
          LEFT JOIN users u ON u.id = d.us_add
          WHERE d.active='1'
          ORDER BY d.first_mov DESC";
  return find_by_sql($sql);
}

function sum_distribuciones_by_place($place_id) {
  global $db;
  $place_id = (int)$place_id;
  $sql = "SELECT d.*, p.place AS lugar_nombre, CONCAT_WS(' ', u.name, u.ap_pat, u.ap_mat) AS user_name
          FROM rc_sum_distribucion d
          LEFT JOIN places p ON p.id = d.dist_lugar
          LEFT JOIN users u ON u.id = d.us_add
          WHERE d.active='1' AND d.dist_lugar='{$place_id}'
          ORDER BY d.first_mov DESC";
  return find_by_sql($sql);
}

function sum_find_distribucion($id) {
  global $db;
  $id  = (int)$id;
  $sql = "SELECT d.*, p.place AS lugar_nombre, CONCAT_WS(' ', u.name, u.ap_pat, u.ap_mat) AS user_name
          FROM rc_sum_distribucion d
          LEFT JOIN places p ON p.id = d.dist_lugar
          LEFT JOIN users u ON u.id = d.us_add
          WHERE d.id='{$id}' AND d.active='1' LIMIT 1";
  $r   = find_by_sql($sql);
  return $r ? $r[0] : null;
}

function sum_distribucion_det($dist_id) {
  global $db;
  $dist_id = (int)$dist_id;
  $sql = "SELECT dd.*, p.prod_nombre, p.prod_unidad, p.prod_tipo
          FROM rc_sum_distribucion_det dd
          LEFT JOIN rc_sum_productos p ON p.id = dd.prod_id
          WHERE dd.dist_id='{$dist_id}' AND dd.active='1'
          ORDER BY p.prod_tipo ASC, p.prod_nombre ASC";
  return find_by_sql($sql);
}

function sum_add_distribucion($lugar_id, $obs, $useradd) {
  global $db;
  $lugar_id = (int)$lugar_id;
  $obs      = $db->escape($obs);
  $useradd  = (int)$useradd;
  $date     = make_date();
  $sql = "INSERT INTO rc_sum_distribucion (dist_lugar, dist_obs, dist_estado, us_add, first_mov, last_mov)
          VALUES ('{$lugar_id}', '{$obs}', '1', '{$useradd}', '{$date}', '{$date}')";
  $db->query($sql);
  return $db->insert_id();
}

function sum_add_distribucion_det($dist_id, $prod_id, $cant) {
  global $db;
  $dist_id = (int)$dist_id;
  $prod_id = (int)$prod_id;
  $cant    = (int)$cant;
  $date    = make_date();
  $sql = "INSERT INTO rc_sum_distribucion_det (dist_id, prod_id, cant_dist, first_mov)
          VALUES ('{$dist_id}', '{$prod_id}', '{$cant}', '{$date}')";
  $db->query($sql);
  return $db->affected_rows() === 1;
}

function sum_update_stock_sub($prod_id, $cantidad) {
  global $db;
  $prod_id  = (int)$prod_id;
  $cantidad = (int)$cantidad;
  $date     = make_date();
  $db->query(
    "UPDATE rc_sum_stock
     SET cantidad = cantidad - '{$cantidad}', last_exit='{$date}', last_mov='{$date}'
     WHERE prod_id='{$prod_id}' AND cantidad >= '{$cantidad}'"
  );
  return $db->affected_rows() === 1;
}

function sum_cancel_distribucion($id, $useradd) {
  global $db;
  $id      = (int)$id;
  $useradd = (int)$useradd;
  $date    = make_date();
  $db->query(
    "UPDATE rc_sum_distribucion
     SET dist_estado='2', us_add='{$useradd}', last_mov='{$date}'
     WHERE id='{$id}' AND dist_estado='1'"
  );
  return $db->affected_rows() === 1;
}

// ============================================================
// REQUISICIONES (lugares)
// ============================================================

function sum_add_requisicion($lugar_id, $desc, $fecha_necesidad, $folio, $useradd) {
  global $db;
  $lugar_id = (int)$lugar_id;
  $desc     = $db->escape($desc);
  $fecha    = $fecha_necesidad ? "'" . $db->escape($fecha_necesidad) . "'" : 'NULL';
  $folio    = $db->escape($folio);
  $useradd  = (int)$useradd;
  $date     = make_date();
  $sql = "INSERT INTO rc_sum_requisicion (req_folio, req_lugar, req_desc, req_fecha_necesidad, req_estado, us_add, first_mov, last_mov)
          VALUES ('{$folio}', '{$lugar_id}', '{$desc}', {$fecha}, '1', '{$useradd}', '{$date}', '{$date}')";
  $db->query($sql);
  return $db->insert_id();
}

function sum_add_requisicion_det($req_id, $prod_id, $cant_sol) {
  global $db;
  $req_id   = (int)$req_id;
  $prod_id  = (int)$prod_id;
  $cant_sol = (int)$cant_sol;
  $date     = make_date();
  $sql = "INSERT INTO rc_sum_requisicion_det (req_id, prod_id, cant_sol, first_mov)
          VALUES ('{$req_id}', '{$prod_id}', '{$cant_sol}', '{$date}')";
  $db->query($sql);
  return $db->affected_rows() === 1;
}

function sum_requisiciones_by_lugar_abiertas($lugar_id) {
  global $db;
  $lugar_id = (int)$lugar_id;
  $sql = "SELECT r.*, CONCAT_WS(' ', u.name, u.ap_pat, u.ap_mat) AS user_name
          FROM rc_sum_requisicion r
          LEFT JOIN users u ON u.id = r.us_add
          WHERE r.active='1' AND r.req_lugar='{$lugar_id}' AND r.req_estado IN (1,2,3)
          ORDER BY r.first_mov DESC LIMIT 5";
  return find_by_sql($sql);
}

function sum_requisiciones_by_lugar_cerradas($lugar_id) {
  global $db;
  $lugar_id = (int)$lugar_id;
  $sql = "SELECT r.*, CONCAT_WS(' ', u.name, u.ap_pat, u.ap_mat) AS user_name
          FROM rc_sum_requisicion r
          LEFT JOIN users u ON u.id = r.us_add
          WHERE r.active='1' AND r.req_lugar='{$lugar_id}' AND r.req_estado IN (4,5,6)
          ORDER BY r.last_mov DESC LIMIT 5";
  return find_by_sql($sql);
}

function sum_all_requisiciones() {
  global $db;
  $sql = "SELECT r.*, p.place AS lugar_nombre, CONCAT_WS(' ', u.name, u.ap_pat, u.ap_mat) AS user_name
          FROM rc_sum_requisicion r
          LEFT JOIN places p ON p.id = r.req_lugar
          LEFT JOIN users u ON u.id = r.us_add
          WHERE r.active='1'
          ORDER BY r.first_mov DESC";
  return find_by_sql($sql);
}

function sum_find_requisicion($id) {
  global $db;
  $id  = (int)$id;
  $sql = "SELECT r.*, p.place AS lugar_nombre, CONCAT_WS(' ', u.name, u.ap_pat, u.ap_mat) AS user_name
          FROM rc_sum_requisicion r
          LEFT JOIN places p ON p.id = r.req_lugar
          LEFT JOIN users u ON u.id = r.us_add
          WHERE r.id='{$id}' AND r.active='1' LIMIT 1";
  $r = find_by_sql($sql);
  return $r ? $r[0] : null;
}

function sum_requisicion_det($req_id) {
  global $db;
  $req_id = (int)$req_id;
  $sql = "SELECT rd.*, p.prod_nombre, p.prod_unidad, p.prod_tipo
          FROM rc_sum_requisicion_det rd
          LEFT JOIN rc_sum_productos p ON p.id = rd.prod_id
          WHERE rd.req_id='{$req_id}' AND rd.active='1'
          ORDER BY p.prod_tipo ASC, p.prod_nombre ASC";
  return find_by_sql($sql);
}

function sum_cancel_requisicion($id, $useradd) {
  global $db;
  $id      = (int)$id;
  $useradd = (int)$useradd;
  $date    = make_date();
  $sql = "UPDATE rc_sum_requisicion
          SET req_estado='6', us_mod='{$useradd}', last_mov='{$date}'
          WHERE id='{$id}' AND req_estado='1'";
  $db->query($sql);
  return $db->affected_rows() === 1;
}

function sum_update_requisicion_estado($id, $estado, $nota, $useradd) {
  global $db;
  $id      = (int)$id;
  $estado  = (int)$estado;
  $nota    = $db->escape($nota);
  $useradd = (int)$useradd;
  $date    = make_date();
  $sql = "UPDATE rc_sum_requisicion
          SET req_estado='{$estado}', req_nota='{$nota}', us_mod='{$useradd}', last_mov='{$date}'
          WHERE id='{$id}'";
  $db->query($sql);
  return $db->affected_rows() === 1;
}

// ============================================================
// CÓDIGO DE LUGAR (confirmación de entregas)
// ============================================================

function sum_get_lugar_codigo($lugar_id) {
  global $db;
  $lugar_id = (int)$lugar_id;
  $sql = "SELECT * FROM rc_sum_lugar_codigo WHERE lugar_id='{$lugar_id}' AND active='1' LIMIT 1";
  $r   = find_by_sql($sql);
  return $r ? $r[0] : null;
}

function sum_generar_codigo_lugar() {
  $chars  = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
  $codigo = '';
  for ($i = 0; $i < 8; $i++) {
    $codigo .= $chars[random_int(0, strlen($chars) - 1)];
  }
  return $codigo;
}

function sum_set_lugar_codigo($lugar_id, $codigo_plano, $useradd) {
  global $db;
  $lugar_id = (int)$lugar_id;
  $codigo   = $db->escape(encri_d_block(strtoupper(trim($codigo_plano))));
  $useradd  = (int)$useradd;
  $date     = make_date();
  $sql = "INSERT INTO rc_sum_lugar_codigo (lugar_id, codigo, us_mod, first_mov, last_mov)
          VALUES ('{$lugar_id}', '{$codigo}', '{$useradd}', '{$date}', '{$date}')
          ON DUPLICATE KEY UPDATE
            codigo   = '{$codigo}',
            us_mod   = '{$useradd}',
            last_mov = '{$date}'";
  $db->query($sql);
  return true;
}

function sum_check_lugar_codigo($lugar_id, $codigo_plano) {
  $row = sum_get_lugar_codigo($lugar_id);
  if (!$row) return false;
  $codigo_guardado = decri_d_block($row['codigo']);
  return $codigo_guardado === strtoupper(trim($codigo_plano));
}

function sum_all_lugares_con_codigo() {
  global $db;
  $sql = "SELECT pl.id AS lugar_id, pl.place AS lugar_nombre, lc.codigo, lc.last_mov
          FROM places pl
          LEFT JOIN rc_sum_lugar_codigo lc ON lc.lugar_id = pl.id AND lc.active='1'
          ORDER BY pl.place ASC";
  return find_by_sql($sql);
}

// ============================================================
// LOG
// ============================================================

function sum_log($tabla, $ref_id, $accion, $detalle, $useradd) {
  global $db;
  $tabla   = $db->escape($tabla);
  $ref_id  = (int)$ref_id;
  $accion  = $db->escape($accion);
  $detalle = $db->escape($detalle);
  $useradd = (int)$useradd;
  $date    = make_date();
  $sql = "INSERT INTO rc_sum_log (log_tabla, log_ref_id, log_accion, log_detalle, us_log, first_mov)
          VALUES ('{$tabla}', '{$ref_id}', '{$accion}', '{$detalle}', '{$useradd}', '{$date}')";
  $db->query($sql);
}


