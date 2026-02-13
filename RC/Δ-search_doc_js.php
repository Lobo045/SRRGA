<?php
  require_once('includes/load.php');
  if (!$session->isUserLoggedIn(true)) { redirect('index.php', false);}
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uarea = remove_junk(ucfirst($user['user_dept']));
?>

<?php
 // Auto suggetion
    $html = '';
   if(isset($_POST['sugpro_doc_s']) && strlen($_POST['sugpro_doc_s']))
   {
     $solicitudes = find_doc_by_control($_POST['sugpro_doc_s']);
     if($solicitudes){
        foreach ($solicitudes as $solicitud):
           $html .= "<li class=\"list-group-item\">";
           $html .= $solicitud['data_id_int'];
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
  if(isset($_POST['find_code']) && strlen($_POST['find_code']))
  {
    $solact_title = remove_junk($db->escape($_POST['find_code']));
    if($results = find_all_doc_info_by_control($solact_title)){
      foreach ($results as $result) {
        $html .= "<tr>";
        $html .= "<td class=\"text-center\">".count_id()."</td>";
        $html  .= "<td class=\"text-center\">".$result['data_id_int']."</td>";
        if ($result['data_type'] === '1')      {$html  .= "<td class=\"text-center\"><span class=\"label label-info\">Particular</span></td></td>";}
        elseif ($result['data_type'] === '2')  {$html  .= "<td class=\"text-center\"><span class=\"label label-info\">Dependencia</span></td>";}
        elseif ($result['data_type'] === '3')  {$html  .= "<td class=\"text-center\"><span class=\"label label-danger\">COVID</span></td></td>";}
        elseif ($result['data_type'] === '4')  {$html  .= "<td class=\"text-center\"><span class=\"label label-info\">Modulos</span></td></td>";}
        elseif ($result['data_type'] === '5')  {$html  .= "<td class=\"text-center\"><span class=\"label label-warning\">Matrimonios Colectivos</span></td></td>";}
        elseif ($result['data_type'] === '6')  {$html  .= "<td class=\"text-center\"><span class=\"label label-info\">Organizacion Particular</span></td></td>";}
        $concept = find_concept_Δ($result['concept']); foreach ($concept as $con): $html  .= "<td class=\"text-center\">".$con['con_name']."</td>"; endforeach;
        $html .= "<td class=\"text-center\">".$result['name_mod']."</td>";
        $usadd = find_user_Δ($result['us_add']); foreach ($usadd as $usera): $html  .= "<td class=\"text-center\">".$usera['usadd']."</td>"; endforeach;
      if($vista === 'Si'){
        $html  .= "<td class=\"text-center\">".read_dateofftime($result['first_mov'])."</td>";
        $html  .= "<td class=\"text-center\">".read_dateofftime($result['last_mov'])."</td>";
      }


        if ($result['doc_sol'] === '1')      {$html  .= "<td class=\"text-center\"><span class=\"label label-warning\">Pendiente de Liberar</span></td></td>";}
        elseif ($result['doc_sol'] === '2')  {$html  .= "<td class=\"text-center\"><span class=\"label label-info\">Pendiente</span></td>";}
        elseif ($result['doc_sol'] === '3')  {$html  .= "<td class=\"text-center\"><span class=\"label label-danger\">Error</span></td></td>";}
        elseif ($result['doc_sol'] === '4')  {$html  .= "<td class=\"text-center\"><span class=\"label label-success\">Finalizado</span></td></td>";}
        elseif ($result['doc_sol'] === '5')  {$html  .= "<td class=\"text-center\"><span class=\"label label-warning\">(N/A)</span></td></td>";}
        elseif ($result['doc_sol'] === '6')  {$html  .= "<td class=\"text-center\"><span class=\"label label-info\">Editado y Pendiente de Liberar</span></td></td>";}

        $views_count = join_Δ_sum_views($result['id']); foreach ($views_count as $vcount):  
          if ($vcount['views'] === NULL){$html .= "<td class=\"text-center\">0</td>";} 
          elseif ($vcount['views'] > '0'){
            $html  .= "<td class=\"text-center\">".$vcount['views']."</td>";} 
        endforeach;

        $reply_count = join_Δ_sum_reply($result['id']); foreach ($reply_count as $rcount):  
          if ($rcount['reply'] === '0'){$html .= "<td class=\"text-center\">0</td>";} 
          elseif ($rcount['reply'] > '0'){
          $html  .= "<td class=\"text-center\">".$rcount['reply']."</td>";} 
        endforeach;

        $docs_count = join_Δ_sum_docs_nv($result['id']);  foreach ($docs_count as $rdocs):    
          if ($rdocs['docs'] === '0'){$html .= "<td class=\"text-center\">0</td>";} 
          elseif ($rdocs['docs'] > '0'){
            $html  .= "<td class=\"text-center\">".$rdocs['docs']."</td>";} 
        endforeach;

        $docs_count = join_Δ_sum_docs($result['id']);  foreach ($docs_count as $rdocs):    
          if ($rdocs['docs'] === '0'){$html .= "<td class=\"text-center\">0</td>";} 
          elseif ($rdocs['docs'] > '0'){
            $html  .= "<td class=\"text-center\">".$rdocs['docs']."</td>";} 
        endforeach;



        $html  .= "<td class=\"text-center\">";
          $html  .= "<a href=\"Δ-view_data?data=".$result['id']."\" class=\"btn btn-info btn-xs\"  title=\"Ver\" data-toggle=\"tooltip\"><span class=\"glyphicon-btn-s glyphicon-search\"></span></a>";
          $docs_count   = join_Δ_sum_docs($result['id']);  foreach ($docs_count as $rdocs):  
          if ($rdocs['docs'] === '0')
          {
            $html  .= "<a href=\"Δ-edit_doc?id=".$result['id']."\" class=\"btn btn-warning btn-xs\"  title=\"Editar\" data-toggle=\"tooltip\"><span class=\"glyphicon-btn-s glyphicon-pencil\"></span></a>";
          }
          if ($rdocs['docs'] > '0')
          {
            $html  .= "<a class=\"btn btn-disabled btn-xs\"  title=\"No se puede editar con oficios en la solicitud\" data-toggle=\"tooltip\"><span class=\"glyphicon-btn-s glyphicon-pencil\"></span></a>";
          }
          if($result['doc_sol'] === '1' || $result['doc_sol'] === '2' || $result['doc_sol'] === '6') {
            if($result['us_add'] <> $usfix) {
              $html  .= "<a href=\"Δ-edit_doc?id=".$result['id']."\" class=\"btn btn-disabled btn-xs\"  title=\"No es el usuario que agrego la solicitud.\" data-toggle=\"tooltip\">
              <span class=\"glyphicon-btn-s glyphicon-info-sign\"></span>
              </a>";
            }
            if($result['us_add'] === $usfix) {
              $html  .= "<a href=\"Δ-reply_doc?data=".$result['id']."\" class=\"btn btn-accept btn-xs\"  title=\"Atender\" data-toggle=\"tooltip\"><span class=\"glyphicon-btn-s glyphicon-flag\"></span></a>";
            }
            if('1' === $uarea) {
              $html  .= "<a href=\"Δ-reply_doc?data=".$result['id']."\" class=\"btn btn-accept btn-xs\"  title=\"Acceso\" data-toggle=\"tooltip\"><span class=\"glyphicon-btn-s glyphicon-flag\"></span></a>";
            }
          }

        $html  .= "</td>";

      endforeach;



        $html  .= "</tr>";
      }
    } else {
      $html ='<tr><td class="text-center" colspan = "15">La peticion no se encuentra.</td></tr>';
    }
    echo json_encode($html);
  }
 ?>
