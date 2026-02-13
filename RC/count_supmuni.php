<?php
  $page_title = 'Reportes por Oficialia';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page      
   page_require_level(9);
?>

<?php
 $date1 = make_date("Y-m");
 $date2 = make_date("Y-m");
 $c_user          = count_by_id('users');
 $c_useract          = count_by_idact('users');
 $user = current_user();
 $urank = remove_junk(ucfirst($user['user_level']));
 $count = count_sup_mun_ofi();
 $counttot = count_sup_total();
?>

<?php 
                if ($urank === '5')
                redirect('home.php',false);
                elseif ($urank === '4')
                echo'';
                elseif ($urank === '3')
                echo'';
                elseif ($urank === '2')
                echo'';
                elseif ($urank === '1')
                echo'';
                else
                redirect('home.php',false);
?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
   <div class="col-md-6">
     <?php echo display_msg($msg); ?>
   </div>
</div>

<div class="row">
<?php  foreach ($counttot as $contt): ?>
<div class="col-md-12">
       <div class="panel panel-box clearfix">
         <div class="panel-icon pull-left bg-lilac">
         <span class="glyphicon-panel glyphicon-book"></span>
        </div>
        <div class="panel-value pull-right">
              <tr>
                  </div>
                </td>
                
              </tr>
            </tbody>
          </table>
          <h2 class="margin-top">Total de Reportes: <?php  echo $contt['COUNT(*)']; ?> </h2>
        </div>
       </div>
<?php endforeach; ?>
</div>

<?php  foreach ($count as $cont): ?>
<div class="row">
<div class="col-md-4">
  <div class="panel panel-box clearfix"><div class="panel-icon pull-left bg-metalicgreen"><span class="glyphicon-panel glyphicon-map-marker"></span></div>
    <h4 class="margin-top">Reportes: <?php  echo $cont['COUNT(*)']; ?></h4>
    <h5 class="margin-top"><?php echo remove_junk($cont['ofi_sup']); ?>° de <?php echo remove_junk($cont['name']);?></h5>
</div></div></div>
<?php endforeach; ?>


<?php include_once('layouts/footer.php'); ?>
