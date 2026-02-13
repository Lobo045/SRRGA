<?php
  require_once('includes/load.php');
  if (!$session->isUserLoggedIn(true)) { redirect('index.php', false);}
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $fecha = date('Y-m-d');
  $fecha_mod = date('Y-m-d H:i:s',strtotime($now.'-1 day,0 month,0 Year,0 hours,0 min'));
  $fecha_1 = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));
?>

<?php
 // Auto suggetion
    $html = '';
   if(isset($_POST['32_sugpro']) && strlen($_POST['32_sugpro']))
   {
     $solicitudes = find_ord_by_cert($_POST['32_sugpro']);
     if($solicitudes){
        foreach ($solicitudes as $solicitud):
           $html .= "<li class=\"list-group-item\">";
           $html .= $solicitud['pro_cert'];
           $html .= "</li>";
         endforeach;
      } else {
        $html .= '<li onClick=\"fill(\''.addslashes().'\')\" class=\"list-group-item\">';
        $html .= 'Sin Coincidencias';
        $html .= "</li>";
      }
      echo json_encode($html);
   }
 ?>

 <?php
 // find all product
  if(isset($_POST['find_cert']) && strlen($_POST['find_cert']))
  {
    $solact_title = remove_junk($db->escape($_POST['find_cert']));
    if($results = find_all_ord_info_by_cert($solact_title)){
        foreach ($results as $result) {
          $html .= "<tr>";
          $html .= "<td align=\"center\" id=\"s_name\">".$result['id']."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\">".$result['namedif']."</td>";

          if (remove_junk($result['pro_death']) === '0'){
            $html  .= "<td align=\"center\" id=\"s_name\"><span class=\"label label-danger\">(N/A)</span></td>";
          }
          if (remove_junk($result['pro_death']) === '1'){
            $html  .= "<td align=\"center\" id=\"s_name\"><span class=\"label label-danger\">Muerte Fetal</span></td>";
          }
          if (remove_junk($result['pro_death']) === '2'){
            $html  .= "<td align=\"center\" id=\"s_name\"><span class=\"label label-info\">Fallecimiento</span></td>";
          }
          $html .= "<td align=\"center\" id=\"s_name\">".$result['pro_cert']."</td>";
          

          if (empty($result['pro_folio'])){
            $html  .= "<td align=\"center\" id=\"s_name\"><span class=\"label label-warning\">Pendiente de Folio</span></td>";
          }
          if (isset($result['pro_folio'])){
            $html .= "<td align=\"center\" id=\"s_name\">".$result['pro_folio']."</td>";
          }
          // IF
            if (remove_junk($result['pro_tip_mortuary']) === '0'){
              $html  .= "<td align=\"center\" id=\"s_name\"><span class=\"label label-danger\">(N/A)</span></td>";
            }
            if (remove_junk($result['pro_tip_mortuary']) === '1'){
              $html  .= "<td align=\"center\" id=\"s_name\"><span class=\"label label-info\">Panteón</span></td>";
            }
            if (remove_junk($result['pro_tip_mortuary']) === '2'){
              $html  .= "<td align=\"center\" id=\"s_name\"><span class=\"label label-danger\">Crematorio</span></td>";
            }
          // IF
          $html  .= "<td align=\"center\" id=\"s_name\">".$result['usadd']."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\">".read_date($result['first_mov'])."</td>";

          if (empty($result['usatend'])){
            $html .= "<td align=\"center\" id=\"s_name\">Sin atender</td>";
          }
          else{
            $html  .= "<td align=\"center\" id=\"s_name\">".$result['usatend']."</td>";
          }



          if (empty($result['attend_mov'])){
            $html .= "<td align=\"center\" id=\"s_name\">Sin atender</td>";
          }
          else{
            $html .= "<td align=\"center\" id=\"s_name\">".read_date($result['attend_mov'])."</td>";
          }

          $html .= "<td align=\"center\" id=\"s_name\">".date_full($result['fetch_delivery'])."</td>";

          $html  .= "<td align=\"center\" id=\"s_name\">";
          $html  .= "<a href=\"32-view_data_def?data=".$result['id']."\" class=\"btn btn-info btn-xs\"  title=\"Ver\" data-toggle=\"tooltip\">
                    <img class=\"img-minbot\" src=\"./libs/css/img/W/magni.png\">
                    </a>";

          if(remove_junk($result['us_add']) === $usfix){
            if (remove_junk($result['pro_solu']) === '1'){
              $html  .= "<a href=\"32-print_receipt?id=".$result['id']."\" class=\"btn btn-info btn-xs\" target=\"_blank\"  title=\"Imprimir\" data-toggle=\"tooltip\">
                        <span class=\"glyphicon-btn-s glyphicon-print\"></span>
                        </a>";

              $html  .= "<a href=\"32-edit_data_def?data=".$result['id']."\" class=\"btn btn-warning btn-xs\" title=\"Editar\" data-toggle=\"tooltip\">
                        <span class=\"glyphicon-btn-s glyphicon-pencil\"></span>
                        </a>";
            }
            if (remove_junk($result['pro_solu']) === '6'){
              $html  .= "<a href=\"32-print_receipt?id=".$result['id']."\" class=\"btn btn-info btn-xs\" target=\"_blank\"  title=\"Imprimir\" data-toggle=\"tooltip\">
                        <span class=\"glyphicon-btn-s glyphicon-print\"></span>
                        </a>";
              $html  .= "<a href=\"32-edit_data_def?data=".$result['id']."\" class=\"btn btn-warning btn-xs\" title=\"Editar\" data-toggle=\"tooltip\">
                        <span class=\"glyphicon-btn-s glyphicon-pencil\"></span>
                        </a>";
            }
          }

          if((read_date_24h($result['last_mov'])) > $fecha_mod){
            if(remove_junk($result['us_attend']) === $usfix){
              if (remove_junk($result['pro_solu']) === '4'){
                $html  .= "<a href=\"32-edit_rev_data_def?data=".$result['id']."\" class=\"btn btn-warning btn-xs\"  title=\"Agregar Folio\" data-toggle=\"tooltip\">
                <span class=\"glyphicon-btn-s glyphicon-pencil\"></span>
                </a>";
              }
            }
          }

          if (remove_junk($result['pro_solu']) === '1')
          {
            $html  .= "<a href=\"32-rev_data_def?data=".$result['id']."\" class=\"btn btn-accept btn-xs\"  title=\"Agregar Folio\" data-toggle=\"tooltip\">
            <img class=\"img-minbot\" src=\"./libs/css/img/W/category.png\">
            </a>";
          }
          if (remove_junk($result['pro_solu']) === '6')
          {
            $html  .= "<a href=\"32-rev_data_def?data=".$result['id']."\" class=\"btn btn-accept btn-xs\"  title=\"Agregar Folio\" data-toggle=\"tooltip\">
            <img class=\"img-minbot\" src=\"./libs/css/img/W/category.png\">
            </a>";
          }

          $html  .= "</td>";
          $html  .= "</tr>";

        }
    } else {
        $html ='<tr><td>No se encuentra el registro.</td></tr>';
    }

    echo json_encode($html);
  }
 ?>
