<?php
require_once('includes/load.php');
page_require_level(1);

$errors = [];
$ok     = [];

$tables = [
  'rc_sum_productos' => "CREATE TABLE IF NOT EXISTS `rc_sum_productos` (
    `id`          INT(11) NOT NULL AUTO_INCREMENT,
    `prod_nombre` VARCHAR(150) NOT NULL,
    `prod_clave`  VARCHAR(14) DEFAULT NULL,
    `prod_precio` DECIMAL(10,2) NOT NULL DEFAULT '0.00',
    `prod_desc`   VARCHAR(300) DEFAULT NULL,
    `prod_tipo`   TINYINT(1) NOT NULL DEFAULT '1',
    `prod_unidad` VARCHAR(30) NOT NULL DEFAULT 'pza',
    `prod_piezas_caja`  INT(11) DEFAULT NULL,
    `prod_unidad_pieza` VARCHAR(30) DEFAULT NULL,
    `us_add`      INT(11) NOT NULL DEFAULT '0',
    `us_mod`      INT(11) NOT NULL DEFAULT '0',
    `active`      TINYINT(1) NOT NULL DEFAULT '1',
    `first_mov`   DATETIME DEFAULT NULL,
    `last_mov`    DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8",

  'rc_sum_pedidos' => "CREATE TABLE IF NOT EXISTS `rc_sum_pedidos` (
    `id`         INT(11) NOT NULL AUTO_INCREMENT,
    `ped_folio`  VARCHAR(20) NOT NULL,
    `ped_desc`   VARCHAR(300) DEFAULT NULL,
    `ped_estado` TINYINT(1) NOT NULL DEFAULT '1',
    `us_add`     INT(11) NOT NULL DEFAULT '0',
    `us_mod`     INT(11) NOT NULL DEFAULT '0',
    `active`     TINYINT(1) NOT NULL DEFAULT '1',
    `first_mov`  DATETIME DEFAULT NULL,
    `last_mov`   DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8",

  'rc_sum_pedidos_det' => "CREATE TABLE IF NOT EXISTS `rc_sum_pedidos_det` (
    `id`        INT(11) NOT NULL AUTO_INCREMENT,
    `ped_id`    INT(11) NOT NULL,
    `prod_id`   INT(11) NOT NULL,
    `cant_sol`  INT(11) NOT NULL DEFAULT '0',
    `cant_rec`  INT(11) NOT NULL DEFAULT '0',
    `active`    TINYINT(1) NOT NULL DEFAULT '1',
    `first_mov` DATETIME DEFAULT NULL,
    `last_mov`  DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8",

  'rc_sum_recepcion' => "CREATE TABLE IF NOT EXISTS `rc_sum_recepcion` (
    `id`         INT(11) NOT NULL AUTO_INCREMENT,
    `rec_ped_id` INT(11) NOT NULL,
    `rec_obs`    VARCHAR(300) DEFAULT NULL,
    `rec_estado` TINYINT(1) NOT NULL DEFAULT '1',
    `us_add`     INT(11) NOT NULL DEFAULT '0',
    `active`     TINYINT(1) NOT NULL DEFAULT '1',
    `first_mov`  DATETIME DEFAULT NULL,
    `last_mov`   DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8",

  'rc_sum_recepcion_det' => "CREATE TABLE IF NOT EXISTS `rc_sum_recepcion_det` (
    `id`           INT(11) NOT NULL AUTO_INCREMENT,
    `rec_id`       INT(11) NOT NULL,
    `prod_id`      INT(11) NOT NULL,
    `ped_det_id`   INT(11) NOT NULL,
    `cant_rec`     INT(11) NOT NULL DEFAULT '0',
    `cant_sol`     INT(11) NOT NULL DEFAULT '0',
    `discrepancia` TINYINT(1) NOT NULL DEFAULT '0',
    `obs_det`      VARCHAR(200) DEFAULT NULL,
    `active`       TINYINT(1) NOT NULL DEFAULT '1',
    `first_mov`    DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8",

  'rc_sum_stock' => "CREATE TABLE IF NOT EXISTS `rc_sum_stock` (
    `id`         INT(11) NOT NULL AUTO_INCREMENT,
    `prod_id`    INT(11) NOT NULL,
    `cantidad`   INT(11) NOT NULL DEFAULT '0',
    `cant_cajas` INT(11) NOT NULL DEFAULT '0',
    `last_entry` DATETIME DEFAULT NULL,
    `last_exit`  DATETIME DEFAULT NULL,
    `last_mov`   DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `prod_id` (`prod_id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8",

  'rc_sum_distribucion' => "CREATE TABLE IF NOT EXISTS `rc_sum_distribucion` (
    `id`          INT(11) NOT NULL AUTO_INCREMENT,
    `dist_lugar`  INT(11) NOT NULL,
    `dist_obs`    VARCHAR(300) DEFAULT NULL,
    `dist_estado` TINYINT(1) NOT NULL DEFAULT '1',
    `us_add`      INT(11) NOT NULL DEFAULT '0',
    `active`      TINYINT(1) NOT NULL DEFAULT '1',
    `first_mov`   DATETIME DEFAULT NULL,
    `last_mov`    DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8",

  'rc_sum_distribucion_det' => "CREATE TABLE IF NOT EXISTS `rc_sum_distribucion_det` (
    `id`        INT(11) NOT NULL AUTO_INCREMENT,
    `dist_id`   INT(11) NOT NULL,
    `prod_id`   INT(11) NOT NULL,
    `cant_dist` INT(11) NOT NULL DEFAULT '0',
    `active`    TINYINT(1) NOT NULL DEFAULT '1',
    `first_mov` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8",

  'rc_sum_log' => "CREATE TABLE IF NOT EXISTS `rc_sum_log` (
    `id`          INT(11) NOT NULL AUTO_INCREMENT,
    `log_tabla`   VARCHAR(50) NOT NULL,
    `log_ref_id`  INT(11) NOT NULL DEFAULT '0',
    `log_accion`  VARCHAR(100) NOT NULL,
    `log_detalle` VARCHAR(300) DEFAULT NULL,
    `us_log`      INT(11) NOT NULL DEFAULT '0',
    `first_mov`   DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8",

  'rc_sum_requisicion' => "CREATE TABLE IF NOT EXISTS `rc_sum_requisicion` (
    `id`                  INT(11) NOT NULL AUTO_INCREMENT,
    `req_folio`           VARCHAR(20) NOT NULL,
    `req_lugar`           INT(11) NOT NULL,
    `req_desc`            VARCHAR(300) DEFAULT NULL,
    `req_fecha_necesidad` DATE DEFAULT NULL,
    `req_estado`          TINYINT(1) NOT NULL DEFAULT '1',
    `req_nota`            VARCHAR(300) DEFAULT NULL,
    `us_add`              INT(11) NOT NULL DEFAULT '0',
    `us_mod`              INT(11) NOT NULL DEFAULT '0',
    `active`              TINYINT(1) NOT NULL DEFAULT '1',
    `first_mov`           DATETIME DEFAULT NULL,
    `last_mov`            DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8",

  'rc_sum_requisicion_det' => "CREATE TABLE IF NOT EXISTS `rc_sum_requisicion_det` (
    `id`        INT(11) NOT NULL AUTO_INCREMENT,
    `req_id`    INT(11) NOT NULL,
    `prod_id`   INT(11) NOT NULL,
    `cant_sol`  INT(11) NOT NULL DEFAULT '0',
    `active`    TINYINT(1) NOT NULL DEFAULT '1',
    `first_mov` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8",

  'rc_sum_lugar_codigo' => "CREATE TABLE IF NOT EXISTS `rc_sum_lugar_codigo` (
    `id`        INT(11) NOT NULL AUTO_INCREMENT,
    `lugar_id`  INT(11) NOT NULL,
    `codigo`    VARCHAR(255) NOT NULL,
    `us_mod`    INT(11) NOT NULL DEFAULT '0',
    `active`    TINYINT(1) NOT NULL DEFAULT '1',
    `first_mov` DATETIME DEFAULT NULL,
    `last_mov`  DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `lugar_id` (`lugar_id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8",

  'rc_sum_categorias' => "CREATE TABLE IF NOT EXISTS `rc_sum_categorias` (
    `id`         INT(11) NOT NULL AUTO_INCREMENT,
    `cat_nombre` VARCHAR(50) NOT NULL,
    `cat_color`  VARCHAR(20) NOT NULL DEFAULT 'default',
    `us_add`     INT(11) NOT NULL DEFAULT '0',
    `us_mod`     INT(11) NOT NULL DEFAULT '0',
    `active`     TINYINT(1) NOT NULL DEFAULT '1',
    `first_mov`  DATETIME DEFAULT NULL,
    `last_mov`   DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8",
];

foreach ($tables as $name => $sql) {
  $db->query($sql);
  if ($db->affected_rows() !== false) {
    $ok[] = $name;
  } else {
    $errors[] = $name;
  }
}

// Migración: agrega prod_clave / prod_precio si la tabla ya existía sin estas columnas
$col_check = $db->query("SELECT COUNT(*) AS c FROM information_schema.columns
  WHERE table_schema = DATABASE() AND table_name = 'rc_sum_productos' AND column_name = 'prod_clave'");
$col_row = $db->fetch_array($col_check);
if ((int)$col_row['c'] === 0) {
  $db->query("ALTER TABLE `rc_sum_productos`
    ADD COLUMN `prod_clave` VARCHAR(14) DEFAULT NULL AFTER `prod_nombre`,
    ADD COLUMN `prod_precio` DECIMAL(10,2) NOT NULL DEFAULT '0.00' AFTER `prod_clave`");
  $ok[] = 'rc_sum_productos (prod_clave, prod_precio agregadas)';
}

// Migración: agrega ped_req_folio / ped_req_fecha si la tabla ya existía sin estas columnas
$col_check2 = $db->query("SELECT COUNT(*) AS c FROM information_schema.columns
  WHERE table_schema = DATABASE() AND table_name = 'rc_sum_pedidos' AND column_name = 'ped_req_folio'");
$col_row2 = $db->fetch_array($col_check2);
if ((int)$col_row2['c'] === 0) {
  $db->query("ALTER TABLE `rc_sum_pedidos`
    ADD COLUMN `ped_req_folio` VARCHAR(20) DEFAULT NULL AFTER `ped_desc`,
    ADD COLUMN `ped_req_fecha` DATE DEFAULT NULL AFTER `ped_req_folio`");
  $ok[] = 'rc_sum_pedidos (ped_req_folio, ped_req_fecha agregadas)';
}

// Migración: agrega prod_piezas_caja / prod_unidad_pieza si la tabla ya existía sin estas columnas
$col_check3 = $db->query("SELECT COUNT(*) AS c FROM information_schema.columns
  WHERE table_schema = DATABASE() AND table_name = 'rc_sum_productos' AND column_name = 'prod_piezas_caja'");
$col_row3 = $db->fetch_array($col_check3);
if ((int)$col_row3['c'] === 0) {
  $db->query("ALTER TABLE `rc_sum_productos`
    ADD COLUMN `prod_piezas_caja` INT(11) DEFAULT NULL AFTER `prod_unidad`,
    ADD COLUMN `prod_unidad_pieza` VARCHAR(30) DEFAULT NULL AFTER `prod_piezas_caja`");
  $ok[] = 'rc_sum_productos (prod_piezas_caja, prod_unidad_pieza agregadas)';
}

// Migración: agrega cant_cajas si la tabla ya existía sin esta columna
$col_check4 = $db->query("SELECT COUNT(*) AS c FROM information_schema.columns
  WHERE table_schema = DATABASE() AND table_name = 'rc_sum_stock' AND column_name = 'cant_cajas'");
$col_row4 = $db->fetch_array($col_check4);
if ((int)$col_row4['c'] === 0) {
  $db->query("ALTER TABLE `rc_sum_stock`
    ADD COLUMN `cant_cajas` INT(11) NOT NULL DEFAULT '0' AFTER `cantidad`");
  $ok[] = 'rc_sum_stock (cant_cajas agregada)';
}

// Siembra de las 4 categorías iniciales, conservando sus IDs (1-4) para que
// rc_sum_productos.prod_tipo siga apuntando a lo mismo sin migrar datos.
// INSERT IGNORE: seguro de re-ejecutar, no duplica ni pisa ediciones ya hechas.
$date = make_date();
$db->query("INSERT IGNORE INTO rc_sum_categorias (id, cat_nombre, cat_color, active, first_mov, last_mov) VALUES
  (1, 'Papelería', 'info', 1, '{$date}', '{$date}'),
  (2, 'Limpieza', 'success', 1, '{$date}', '{$date}'),
  (3, 'Consumible/Otro', 'warning', 1, '{$date}', '{$date}'),
  (4, 'Tóner', 'default', 1, '{$date}', '{$date}')");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Instalador Módulo 12-Sum</title>
  <style>
    body { font-family: monospace; padding: 20px; }
    .ok  { color: green; }
    .err { color: red; }
  </style>
</head>
<body>
  <h2>Instalador — Módulo Suministros (12-Sum)</h2>
  <?php foreach ($ok as $t): ?>
    <p class="ok">✓ <?= $t ?></p>
  <?php endforeach; ?>
  <?php foreach ($errors as $t): ?>
    <p class="err">✗ <?= $t ?> — error al crear</p>
  <?php endforeach; ?>
  <?php if (empty($errors)): ?>
    <hr>
    <p class="ok"><strong>Listo. Borra este archivo (12-install.php) antes de continuar.</strong></p>
  <?php endif; ?>
</body>
</html>