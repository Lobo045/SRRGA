<?php
  $page_title = 'Lista de usuarios';
  require_once('includes/load.php');
  $user = current_user();
  $urank = remove_junk(ucfirst($user['user_level']));
  $uarea = remove_junk(ucfirst($user['user_dept']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
?>
<?php
// Checkin What level user has permission to view this page
 page_require_level(2);
//pull out all user form database
 $all_users = find_all_user_inc();
?>

<?php 
                if ($uaenc === '3')
                redirect('home.php',false);
                elseif ($uaenc === '2')
                echo'';
                elseif ($uaenc === '1')
                echo'';
                elseif ($uaenc === '')
                redirect('home.php',false);
?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
   <div class="col-md-10">
     <?php echo display_msg($msg); ?>
     <?php echo remove_junk($see_2); ?>
   </div>
</div>


<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading clearfix">
        <strong>
        <img class="img-tittle" src=".\libs\css\img\B\user.png">
          <span>Usuarios</span>
       </strong>
       <a href="search_user_2" class="btn btn-info pull-right">Buscar Usuario</a>
         <a href="add_user" class="btn btn-info pull-right">Agregar usuario</a>
      </div>
     <div class="panel-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center" style="width: 5px;">No.</th>
            <th class="text-center" style="width: 10%;">Nombre</th>
            <th class="text-center" style="width: 10%;">Apellido Paterno</th>
            <th class="text-center" style="width: 10%;">Apellido Materno</th>
            <th class="text-center" style="width: 10%;">Usuario</th>
            <th class="text-center" style="width: 10%;">Rol de usuario:</th>
            <th class="text-center" style="width: 10%;">Area:</th>
            <th class="text-center" style="width: 10%;">Asignacion:</th>
            <th class="text-center" style="width: 10%;">Lugar:</th>
            <th class="text-center" style="width: 10%;">Estado:</th>
            <th style="text-center" style="width: 15%;">CURP</th>
            <th style="text-center" style="width: 15%;">Último login</th>
            <th class="text-center" style="width: 1px;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach($all_users as $a_user): ?>
          <tr>
           <td class="text-center"><?php echo count_id();?></td>
           <td class="text-center"><?php echo remove_junk(ucwords($a_user['name']))?></td>
           <td class="text-center"><?php echo remove_junk(ucwords($a_user['ap_pat']))?></td>
           <td class="text-center"><?php echo remove_junk(ucwords($a_user['ap_mat']))?></td>
           <td class="text-center"><?php echo remove_junk(ucwords($a_user['username']))?></td>
           <td class="text-center"><?php echo remove_junk(ucwords($a_user['group_name']))?></td>
           <td class="text-center"><?php echo remove_junk(ucwords($a_user['area_name']))?></td>
           <td class="text-center"><?php echo remove_junk(ucwords($a_user['enc_name']))?></td>
           <td class="text-center"><?php echo remove_junk(ucwords($a_user['us_place']))?></td>
           <td class="text-center">
           <?php if($a_user['status'] === '1'): ?>
           <span class="label label-success"><?php echo "Activo"; ?></span>
           <?php else: ?>
           <span class="label label-danger"><?php echo "Inactivo"; ?></span>
           <?php endif;?>
           </td>
           <td class="text-center"><?php echo remove_junk(ucwords($a_user['cp_inf']))?></td>
           <td class="text-center"><?php echo read_date($a_user['last_login'])?></td>
           <td class="text-center">
             <div class="btn-group">
                <a href="edit_user.php?id=<?php echo (int)$a_user['id'];?>" class="btn btn-xs btn-info" data-toggle="tooltip" title="Editar">
                <img class="img-minbot" src=".\libs\css\img\W\edit.png">
               </a>
                </div>
           </td>
          </tr>
        <?php endforeach;?>
       </tbody>
     </table>
     </div>
    </div>
  </div>
</div>
  <?php include_once('layouts/footer.php'); ?>
