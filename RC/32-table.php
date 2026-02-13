
<?php
$page_title = 'turn';
require_once('includes/load.php');
page_require_level(9);
$date_now = date('Y-m-d');
$inu_d_o = table_d($date_now);

function table_d($date_now)
{
  global $db;
  $sql  =" SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',";
  $sql  .=" a.pro_death,a.pro_tip_mortuary,a.pro_cert,a.us_add,a.first_mov,a.last_mov,concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usadd',a.fetch_delivery,a.pro_turn,a.pro_section,a.pro_foja,a.pro_nacta,a.pro_sex,a.pro_ec,a.pro_code,a.pro_algo,a.pro_us_attend,a.us_asign,pro_mod_delivery";
  $sql  .=" FROM 32_pro_ord_inu_2 a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.pro_mun";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.pro_solu";
  $sql  .=" WHERE (a.pro_solu IN ('4') AND a.active='1' AND a.last_mov BETWEEN '{$date_now} 00:00:00' AND '{$date_now} 23:59:59')";
  $sql  .=" ORDER BY last_mov DESC LIMIT 10;";
  return find_by_sql($sql);
}

$fecha = date('Y-m-d');
$fecha_new = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-5 min'));
?>

<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-headingop clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-list"></span>
  <span style="font-size:25px;">Papeleria</span>
    <div class="pull-right">

    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="font-size:25px; width: 1%;">#</th>
            <th class="text-center" style="font-size:25px; width: 20%;">Papeleria:</th>
            <th class="text-center" style="font-size:25px; width: 5%;">Entrega:</th>
            <th class="text-center"style="font-size:25px; width: 10%;">Fecha:</th>
          </tr>
        </thead>
        <tbody>
            <?php foreach ($inu_d_o as $inhum):?>
            <tr>
            <td class="text-center"><?php echo count_id();?></td>
            <td class="text-center" style="font-size:30px;"><?php echo remove_junk($inhum['namedif']);?></td>
            <?php if(read_date_24h($inhum['last_mov']) > $fecha_new):?>
              <td class="text-center" style="font-size:25px;">
                <?php if($inhum['pro_mod_delivery'] === '' || $inhum['pro_mod_delivery'] === '0' || IS_NULL($inhum['pro_mod_delivery'])) echo "N/A";?>
                <?php if($inhum['pro_mod_delivery'] === '1') echo '<span class="label label-success">Modulo 1</span>'; ?>
                <?php if($inhum['pro_mod_delivery'] === '2') echo '<span class="label label-success">Modulo 2</span>'; ?>
                <?php if($inhum['pro_mod_delivery'] === '3') echo '<span class="label label-success">Modulo 3</span>'; ?>
                <?php if($inhum['pro_mod_delivery'] === '4') echo '<span class="label label-success">Modulo 4</span>'; ?>
                <?php if($inhum['pro_mod_delivery'] === '5') echo '<span class="label label-success">Modulo 5</span>'; ?>
                <?php if($inhum['pro_mod_delivery'] === '6') echo '<span class="label label-success">Modulo 6</span>'; ?>
                <?php if($inhum['pro_mod_delivery'] === '7') echo '<span class="label label-success">Modulo 7</span>'; ?>
                <?php if($inhum['pro_mod_delivery'] === '8') echo '<span class="label label-success">Modulo 8</span>'; ?>
              </td>
            <?php else:?>
              <td class="text-center" style="font-size:25px;">
                <?php if($inhum['pro_mod_delivery'] === '' || $inhum['pro_mod_delivery'] === '0' || IS_NULL($inhum['pro_mod_delivery'])) echo "N/A";?>
                <?php if($inhum['pro_mod_delivery'] === '1') echo 'Modulo 1'; ?>
                <?php if($inhum['pro_mod_delivery'] === '2') echo 'Modulo 2'; ?>
                <?php if($inhum['pro_mod_delivery'] === '3') echo 'Modulo 3'; ?>
                <?php if($inhum['pro_mod_delivery'] === '4') echo 'Modulo 4'; ?>
                <?php if($inhum['pro_mod_delivery'] === '5') echo 'Modulo 5'; ?>
                <?php if($inhum['pro_mod_delivery'] === '6') echo 'Modulo 6'; ?>
                <?php if($inhum['pro_mod_delivery'] === '7') echo 'Modulo 7'; ?>
                <?php if($inhum['pro_mod_delivery'] === '8') echo 'Modulo 8'; ?>
              </td>
            <?php endif;?>
            <td class="text-center" style="font-size:25px;"><?php echo read_date($inhum['last_mov']); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
</div></div></div>