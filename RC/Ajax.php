<?php
  require_once('includes/load.php');
  if (!$session->isUserLoggedIn(true)) { redirect('index.php', false);}
?>

<?php
 // Auto suggetion
    $html = '';
   if(isset($_POST['product_name']) && strlen($_POST['product_name']))
   {
     $solicitudes = find_solicitud_by_title($_POST['product_name']);
     if($solicitudes){
        foreach ($solicitudes as $solicitud):
           $html .= "<li class=\"list-group-item\">";
           $html .= $solicitud['regname'];
           $html .= "</li>";
         endforeach;
      } else {

        $html .= '<li onClick=\"fill(\''.addslashes().'\')\" class=\"list-group-item\">';
        $html .= 'No encontrado';
        $html .= "</li>";

      }

      echo json_encode($html);
   }
 ?>

 <?php
 // find all product
  if(isset($_POST['p_name']) && strlen($_POST['p_name']))
  {
    $solact_title = remove_junk($db->escape($_POST['p_name']));
    if($results = find_all_solicitud_info_by_title($solact_title)){
        foreach ($results as $result) {

          $html .= "<tr>";

          $html .= "<td align=\"center\" id=\"s_name\">".$result['id']."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\">".$result['act_name']."</td>";
          $html .= "<td align=\"center\" id=\"s_name\">".$result['nom_reg']." ".$result['apepat_reg']." ".$result['apemat_reg']."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\">".read_dateofftime($result['fechnac_reg'])."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\">".$result['cad_act']."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\">".read_dateofftime($result['first_mov'])."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\">".$result['name_tipo']."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\"><a href=\"view_solicitud.php?id=".$result['id']."\" class=\"btn btn-info btn-xs\"  title=\"Ver\" data-toggle=\"tooltip\">
          <span class=\"glyphicon-btn-xl glyphicon-search\"></span>
          </a></td>";
          $html  .= "</tr>";

        }
    } else {
        $html ='<tr><td>No se encuentra registrado en la base de datos</td></tr>';
    }

    echo json_encode($html);
  }
 ?>
