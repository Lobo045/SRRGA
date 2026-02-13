<?php
  require_once('includes/load.php');
  if (!$session->isUserLoggedIn(true)) { redirect('index.php', false);}
      $user= current_user();
?>

<?php
 // Auto suggetion
    $html = '';
   if(isset($_POST['sugpro_name']) && strlen($_POST['sugpro_name']))
   {
     $solicitudes = find_equip_by_serie($_POST['sugpro_name']);
     if($solicitudes){
        foreach ($solicitudes as $solicitud):
           $html .= "<li class=\"list-group-item\">";
           $html .= $solicitud['pro_ser'];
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
  if(isset($_POST['find_name']) && strlen($_POST['find_name']))
  {
    $solact_title = remove_junk($db->escape($_POST['find_name']));
    if($results = find_all_equip_info_by_serie($solact_title)){
        foreach ($results as $result) {

          $html .= "<tr>";

          $html .= "<td align=\"center\" id=\"s_name\">".$result['id']."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\">".$result['pro_code']."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\">".$result['pro_code_int']."</td>";
          $html .= "<td align=\"center\" id=\"s_name\">".$result['pro_des']."</td>";
          $html .= "<td align=\"center\" id=\"s_name\">".$result['place']."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\">".$result['pro_ser']."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\">".$result['pro_ip']."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\">".$result['asignpro']." ".$result['ap_pat']." ".$result['ap_mat']."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\">".read_dateofftime($result['first_mov'])."</td>";
          $html  .= "<td align=\"center\" id=\"s_name\">".read_dateofftime($result['last_mov'])."</td>";
          if ($result['pro_stat'] === '6')
          {
          $html  .= "<td align=\"center\" id=\"s_name\"><a href=\"view_product.php?id=".$result['id']."\" class=\"btn btn-info btn-xs\"  title=\"Ver\" data-toggle=\"tooltip\">
          <img class=\"img-minbot\" src=\"./libs/css/img/W/magni.png\">
          </a>";
          }
          elseif ($result['pro_stat'] <> '6'){
          $html  .= "<td align=\"center\" id=\"s_name\"><a href=\"view_product.php?id=".$result['id']."\" class=\"btn btn-info btn-xs\"  title=\"Ver\" data-toggle=\"tooltip\">
          <img class=\"img-minbot\" src=\"./libs/css/img/W/magni.png\">
          </a>";
          if($user['user_dept'] === "8" || $user['user_dept'] === "11"){
          }else{
            $html  .= "<a href=\"edit_product.php?id=".$result['id']."\" class=\"btn btn-warning btn-xs\"  title=\"Editar\" data-toggle=\"tooltip\">
            <img class=\"img-minbot\" src=\"./libs/css/img/W/edit.png\">
            </a></td>";
          }
          }
          $html  .= "</tr>";

        }
    } else {
                if($user['user_dept'] === "8" || $user['user_dept'] === "11"){
        $html ='<tr><td>El Equipo no se encuentra registrado en la base de datos</td></tr>';
          }else{
        $html ='<tr><td>El Equipo no se encuentra registrado en la base de datos: <a href="add_product.php" class="btn btn-primary">Agregar Equipo</a></td></tr>';
          }
    }

    echo json_encode($html);
  }
 ?>
