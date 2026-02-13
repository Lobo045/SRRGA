<?php defined('SITE_ROOT'); ?>
<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user             = current_user();
  $all_categories   = find_all('categories');
  $all_photo        = find_all('media');
  //$recent_doc     = find_recent_product_added('4');
  $recent_doc       = join_docs_table_recent_Δ();
  $all_tip          = find_all('tip_enc');
  $all_concept      = find_d_type_concept('1');
  // $all_subcide      = find_d_type_ofi();
  $all_depend       = find_all_A_O('d_dependencies','dep_name','ASC');
  $all_typedoc      = find_allactive('d_type_doc');
  $useradd          = $_SESSION["user_id"];
  $usposition       = remove_junk(ucfirst($user['user_carg']));
  $select           = $_GET['select'];
  $area             = remove_junk(ucfirst($user['user_dept']));

  $turn = auto_turn_Δ('1');// 1: Subcidio
  $trn = $turn['data_turn'];

  $year_input   = date('Y');
  $year_input_1 = ($year_input-1);
  $year_input_2 = ($year_input-2);
  $year_input_3 = ($year_input-3);
  $year_input_4 = ($year_input-4);

  $all_subcide  = ["","DT-PF-55/2025","DT-PF-56/2025","DT-PF-57/2025","DT-PF-58/2025","DT-PF-59/2025","DT-PF-60/2025"];
  $sql_NameOfi = ["","AUTORIDADES","DIRECCIÓN","DIF","BRIGADAS Y MATRIMONIOS COLECTIVOS","AUSENCIA POR DESAPARICION","SEMEFO"];

  $data_20= "HOLAAA"

?>

<?php
  if(isset($_POST['Δ-edit_redaccion'])){

   $req_fields = array('group-name','group-level');
   validate_fields($req_fields);
   if(empty($errors)){
           $name = strtoupper(remove_junk($db->escape($_POST['group-name'])));
          $level = strtoupper(remove_junk($db->escape($_POST['group-level'])));
         $status = remove_junk($db->escape($_POST['status']));

        $query  = "UPDATE d_ofi_type SET ";
        $query .= "ofi_name='{$name}',ofi_num='{$level}',ofi_status='{$status}'";
        $query .= "WHERE ID='{$db->escape($e_group['id'])}'";
        $result = $db->query($query);
         if($result && $db->affected_rows() === 1){
          //sucess
          $session->msg('s',"Grupo se ha actualizado! ");
          redirect('Δ-edit_group.php?id='.(int)$e_group['id'], false);
        } else {
          //failed
          $session->msg('d','Lamentablemente no se ha actualizado el grupo!');
          redirect('Δ-edit_group.php?id='.(int)$e_group['id'], false);
        }
   } else {
     $session->msg("d", $errors);
    redirect('Δ-edit_group.php?id='.(int)$e_group['id'], false);
   }
 }

?>

<?php include_once('layouts/header.php'); ?>

<script>
	function habilitar1(value){
		if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-1").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-1").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-2").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-2").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-3").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-3").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-4").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-4").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-5").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-5").disabled=true;
		}
	}
</script>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>



<?php if(IS_NULL($select)): ?>
  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-th-list"></span>
      <span>Seleccionar Tipo: <?php echo remove_junk($date_complet); ?></span>
      </strong>
    </div>
    <div class="panel-body">
      <a href="Δ-edit_redaccion?<?php echo("id=".$idDoc."&") ?>select=1" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span></span>Jurídico</a>
      <a href="Δ-edit_redaccion?<?php echo("id=".$idDoc."&") ?>select=2" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span></span>Atención al Usuario</a>
      <a href="Δ-edit_redaccion?<?php echo("id=".$idDoc."&") ?>select=3" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span></span>Coordinación de Oficialias</a>
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </div>
  </div></div></div></div>
<?php endif; ?>

<form method="post" action="Δ-add_doc?select=<?php echo remove_junk($select_type); ?>" enctype="multipart/form-data" class="clearfix">
  <?php if(!IS_NULL($select)): ?>
<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
        <strong><span class="glyphicon glyphicon-link"></span><span>Visor de Documentos</span></strong>
        <div class="pull-right">
            <a class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
        </div>
      </div>
      <div class="panel-body">

        <div></div>
        <div contenteditable="true" style="background: white;" class="pdf-view-div">
          <?php if($select === "1"): ?>
            <iframe src="Δ-Juridico.html" style="width:100%; height:100vh; border:small;"></iframe>
            <?php endif; ?>
            <?php if($select === "2"): ?>
            <iframe src="Δ-Atencion.html" style="width:100%; height:100vh; border:small;"></iframe>
            <?php endif; ?>
            <?php if($select === "3"): ?>
            <iframe src="Δ-Oficialias.html" style="width:100%; height:100vh; border:small;"></iframe>
            <?php endif; ?>
          </div>
      <button style=" margin-right: 5%; float: right;" type="submit" name="submit" class="btn btn-info "><i class="glyphicon glyphicon-ok"></i>   Agregar</button>
      </div>
  </div></div></div></div> 
  
    </form>
  <?php endif;?>

<?php include_once('layouts/footer.php'); ?>