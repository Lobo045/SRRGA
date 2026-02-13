<?php include_once('layouts/footer.php'); ?>
<?php
  $page_title = 'Manual';
  require_once('includes/load.php');
  include_once('layouts/header.php');

  // Checkin What level user has permission to view this page
  page_require_level(9);
  $data_id    = $_GET['data'];
  $data_edit  = Δ_find_by_id('D_cont_doc',$data_id);
?>

<?php
    if(isset($_POST['submit'])){
      if(empty($errors)){
        $id_sub   = $data_edit['id'];
        $date     = make_date(); //Fecha
        $Month    = date('m');
        $Year     = date('Y');
        $dir_i      = 'uploads/docs/S/Data-R';
        $PathC      = $Year.'/'.$Month;
        $dir_c      = $dir_i."/".$PathC;
        $useradd          = $_SESSION["user_id"];
        $area             = remove_junk(ucfirst($user['user_dept']));
        $results          = join_Δ_table_o_edit('D_cont_doc',(int)$_GET['data'],'1'); //Reviusar ya que este no cuenta con Type
        $type_doc       = remove_junk($results['file_type_doc']);

        // $name     = remove_junk($data_edit['file_name_i']);
      // else{
      //   $dir_c  = decri_d_form(remove_junk($data_edit['file_dir_i']));
      // }
        $date     = make_date();
        $docs     = new Docs();
        $docs->insert_docs_Δ_i_act($id_sub,$_FILES['file_upload'],$dir_c,$useradd,$area,$type_doc);
          if($docs->process_docs_update_Δ_i_act()){
            $session->msg('s',"Documento Agregado exitosamente. ");
            //redirect('Ψ-control_data_requests', false);
            redirect("Δ-rev_sub_data?data=".$data_id, false);
          } 
          else {
            $err = remove_junk($_FILES['file_upload']['error']);
            $session->msg('d',join($docs->errors));
              redirect("Δ-rev_sub_data?data=".$data_id, false);
          }
      }
       else{
      $session->msg("d", $errors);
        redirect("Δ-rev_sub_data?data=".$data_id,false);
      }
    }
?>


<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><strong><span class="glyphicon-panel glyphicon-paperclip"></span> <span>Anexar Archivo</span></strong>
    </div>
    <form method="POST" enctype="multipart/form-data">
      <table class="table">
        <td class="text-center" style="width: 20%;"> 
          <div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar documento<input type="file" name="file_upload" style="display: none;"></label></span>
            <input type="text" class="form-control" value="<?php echo decri_d_form(remove_junk($data_edit['file_name_d']));?>" readonly>
          </div>
        </td>
      </table>
      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
          <a class="btn btn-danger" href="Δ-rev_sub_data?data=<?php echo $data_id;?>"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Anexar</button>
        </td>
      </table>
    </form>
  </div></div></div>

 <?php include_once('layouts/header.php'); ?>
