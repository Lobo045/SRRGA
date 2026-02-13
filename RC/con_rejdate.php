<?php 

  //Configuracion de la Pagina
    $page_title = 'Constancia de supervisión'; 
    require_once('includes/load.php');
    include_once('layouts/header.php');
    page_require_level(28); //NOTA: esta función verifica el DEPARTAMENTO al que el usuario pertenece

  //Configuracion de Datos Generales
    $user = current_user();
    $user = current_user();
    $uaenc = remove_junk(ucfirst($user['user_enc']));
    $usare = remove_junk(ucfirst($user['user_dept']));

    $cons_id = (int)$_GET['id'];  // id de la constancia de supervicion que se le va enviar el comentario
    //$rows = mostrar_cosupervision_alm($cons_id);
    //echo $cons_id;
  
?>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row">

  <div class="col-md-12"> 

    <div class="panel panel-default"> 

      <div class="panel-format-neutral clearfix"> 
          <strong>
              <span class="glyphicon-panel glyphicon-file"></span>
              <span>Constancia de Proceso</span>
          </strong>
      </div>    
        <br>

        <form method="post" action="con_reject.php">
          
           <input type="hidden" name="id" value="<?php echo $cons_id; ?>">

          <table class="table">


            <td class="text-center" >
              <label for="data-7"style="margin-left: -75px;">Nueva fecha para su reanudación y solventación : </label>
              <br>   <br>
              <input type="date" style="width: 20%; margin-left: 560px;"
              class="text-center form-control" name="newdate" required>
            </td>

            <table class="table">
               <td>
                  <div id="botton-right">
                   <a class="btn btn-danger" onclick="history.go(-1);">
                   <span class="glyphicon-btn-xl glyphicon-arrow-left"></span>
                   Regresar</a>
                   <button type="submit" name="0-add_menu" class="btn btn-upgrade">
                   <span class="glyphicon-btn-xl glyphicon-ok"></span>
                   Continuar</button>
              </div>
            </td> 
          </table>
        </form>

    </div>                         
  </div>               
</div>           

<?php include_once('layouts/footer.php'); ?>
