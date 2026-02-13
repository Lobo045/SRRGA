<?php
  $page_title = 'Lista de Areas';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(2);
  $all_groups = find_allactive('user_area');
?>
<?php include_once('layouts/header.php'); ?>
<div class="row">
   <div class="col-md-12">
     <?php echo display_msg($msg); ?>
   </div>
</div>
<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-heading clearfix">
      <strong>
      <img class="img-tittle" src=".\libs\css\img\B\area.png">
        <span>Departamentos</span>
     </strong>
       <a href="add_area.php" class="btn btn-info pull-right btn-sm">Agregar Area</a>
    </div>
     <div class="panel-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Nombre del Area</th>
            <th class="text-center">Nivel del Area</th>
            <th class="text-center">Estado</th>
            <th class="text-center">Acciones</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach($all_groups as $a_group): ?>
          <tr>
           <td class="text-center"><?php echo count_id();?></td>
           <td class="text-center"><?php echo remove_junk(ucwords($a_group['area_name']))?></td>
           <td class="text-center">
             <?php echo remove_junk(ucwords($a_group['area_asig']))?>
           </td>
           <td class="text-center">
            <?php if($a_group['area_status'] === '1'): ?>
            <span class="label label-success"><?php echo "Activo"; ?></span>
            <?php else:?>
            <span class="label label-danger"><?php echo "Inactivo"; ?></span>
            <?php endif;?>
           </td>
           <td class="text-center">
           <?php
             //<div class="btn-group">
              //<a href="edit_group.php?id=<?php echo (int)$a_group['id'];?x>" class="btn btn-xs btn-warning" data-toggle="tooltip" title="Editar">
              //<img class="img-minbot" src=".\libs\css\img\W\edit.png">
              //</a>
              //<a href="delete_group.php?id=<?php echo (int)$a_group['id'];?X>" class="btn btn-xs btn-danger" data-toggle="tooltip" title="Eliminar">
              //<img class="img-minbot" src=".\libs\css\img\W\trash.png">
              //</a>
              ?>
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
