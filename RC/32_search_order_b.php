<?php
  require_once('includes/load.php');
  if (!$session->isUserLoggedIn(true)) { redirect('index.php', false);}
?>

<?php
 // Auto suggetion
    $html = '';
   if(isset($_POST['name_ord']) && strlen($_POST['name_ord']))
   {
     $solicitudes = find_ord_by_name($_POST['name_ord']);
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
  if(isset($_POST['name_ord']) && strlen($_POST['name_ord']))
  {
    $solact_title = remove_junk($db->escape($_POST['name_ord']));
    if($results = find_all_order_info_by_name($solact_title)){
        foreach ($results as $result) {

          $html .= "<tr>";

          $html .= "<td align=\"center\" id=\"s_name\">".$result['id']."</td>";
          $html .= "<td align=\"center\" id=\"s_name\">".$result['pro_nom_dif']." ".$result['pro_apepat_dif']." ".$result['pro_apemat_dif']."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\">".$result['pro_cert']."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\">".$result['pro_folio']."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\">".read_dateofftime($result['first_mov'])."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\"><a href=\"32-view_data_def?data=".$result['id']."\" class=\"btn btn-info btn-xs\"  title=\"Ver\" data-toggle=\"tooltip\">
          <img class=\"img-minbot\" src=\".\libs\css\img\W\magni.png\">
          </a></td>";
          $html  .= "</tr>";

        }
    } else {
        $html ='<tr><td>No se encuentra la Orden</td></tr>';
    }

    echo json_encode($html);
  }
 ?>
