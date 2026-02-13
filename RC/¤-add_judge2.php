<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registrar Brigada';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();


  $select = $_GET['select'];
  

  $muncipios = mostrar_municipios();
  $actos = ["NACIMIENTO","DEFUNCION","MATRIMONIO","DIVORCIO","RECONOCIMIENTO"];

  $all_brigada = find_all('places');

?>

<?php
if (isset($_POST['¤-add_judge2?select='.$select])) {
    $req_fields = array('data-acto','data-lib','data-ent','data-tomo','data-mun','data-acta','data-ofi','data-bis','data-anio' );
    validate_fields($req_fields);
    
    if(empty($errors)){

      //block 1 
      $acto          = remove_junk($db->escape($_POST['data-acto']));
      $libro         = remove_junk($db->escape($_POST['data-lib']));
      $entidad       = remove_junk($db->escape($_POST['data-ent']));
      $tomo          = remove_junk($db->escape($_POST['data-tomo']));
      $mun           = remove_junk($db->escape($_POST['data-mun']));
      $acta          = remove_junk($db->escape($_POST['data-acta']));
      $oficialia     = remove_junk($db->escape($_POST['data-ofi']));
      $bis           = remove_junk($db->escape($_POST['data-bis']));
      $año           = remove_junk($db->escape($_POST['data-anio']));

      require_once("endpointConcection/nacimento.php");

      $resultado = ["0"];

        $payload = [
          "usuario"=> "FC",
          "pass"=> "Prueba123",
          "tipoConsulta"=> "2",
          "Exacta"=> "1",
          "NOMBRE"=> "JESUS FRANCISCO", 
          "PRIMER_APELLIDO"=> "CABALLERO", 
          "SEGUNDO_APELLIDO"=> "JIMENEZ",
          "CURP"=> "CAJJ841104HVZBMS06"
      ];

      /******************************
       * EJECUCIÓN
       ******************************/
      try {
          $resultado = consumirEndpointJSON($payload);

      } catch (Exception $e) {
        echo $e;
      }


      $URL = '¤-add_judge2?select='.$select.'&id=1';
      $session->msg('s',"Datos de orden agregado");
      // redirect($URL, false);

    } else{
      $session->msg('d', $errors);
      redirect('¤-add_judge2?select='.$select ,false);
    }
          // redirect('¤-add_judge2?select='.$select ,false);

  }
?>
<script>
  function setMunicipios(){
  const state = document.getElementById('state');
  const select = document.getElementById('oficialias');
  // console.log(state.value)
  // municipio.disabled  = false 
    select.innerHTML = "";

  let listMun = <?php echo json_encode($all_brigada); ?>;

  ofi = "ofi"
  let filtered = listMun.filter(item => item.pla_mun_id === state.value);
  console.log(filtered[0].place)

  filtered.forEach(item => {
    const option = document.createElement("option");
    option.value = item.id;      
    option.textContent = item.place;
    select.appendChild(option);
  });
  }
  function setMuni(){
  const select = document.getElementById('oficialias');
  // console.log(select.value)

  }
</script>

<?php include_once('layouts/header.php'); ?>

<div class="panel-body">
  <div class="row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

  <div class="row"><div class="col-md-12"><div class="panel panel-default">
      <!-- center in the vertical axis -->
      <div class="panel-format-neutral clearfix">
        <strong style="display:flex; align-items:center; justify-content; gap:8px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 22 22">
            <path fill="currentColor"
              d="M2 5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2m17 4c.513 0 .936.463.993 1.06l.007.14v7.2c0 1.917-1.249 3.484-2.824 3.594L17 21H7c-1.598 0-2.904-1.499-2.995-3.388L4 17.4v-7.2C4 9.537 4.448 9 5 9zm-5 2h-4l-.117.007a1 1 0 0 0 0 1.986L10 13h4l.117-.007a1 1 0 0 0 0-1.986z" />
          </svg>
          <span>Aclaraciones</span>
        </strong>
      </div>

      <table  class="table">
        <tr>
          <td class="text-left" style="width: 5%;">
            <a id="button1" href="¤-add_judge2?select=1" class="btn btn-primary svg_helper">
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                  <path fill="currentColor" d="M6 17h7v-2H6zm10 0h2V7h-2zM6 13h7v-2H6zm0-4h7V7H6zM2 21V3h20v18zm2-2h16V5H4zm0 0V5z"/>
                </svg>
                <span class="text">Aclaraciones</span>
            </a>
          </td>
          <td class="text-left" style="width: 5%;">
            <a id="button2" href="¤-add_judge2?select=2" class="btn btn-primary svg_helper">
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                <path fill="currentColor" d="m12 6.85l-1.35-1.2q-.35-.3-.763-.475T9 5q-1.05 0-1.775.725T6.5 7.5t.725 1.775T9 10H5.25q-.35-.55-.55-1.175T4.5 7.5q0-1.875 1.313-3.188T9 3q.525 0 1.025.113t.975.362V1h2v2.475q.475-.225.975-.35T15 3q1.875 0 3.188 1.313T19.5 7.5q0 .7-.2 1.325T18.75 10H15q1.05 0 1.775-.725T17.5 7.5t-.725-1.775T15 5q-.475 0-.888.163t-.762.487zM3 22v-6h3.25l.5-4H3v-2h18v2h-3.75l.5 4H21v6zm2-2h14v-2H5zm3.25-4h7.475l-.5-4H8.75zM12 12"/>
              </svg>
              <span class="text">Generales</span>
            </a>
          </td>
          <td class="text-left" style="width: 5%;">
            <a id="button3" href="¤-add_judge2?select=3" class="btn btn-primary svg_helper">
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                <path fill="currentColor" d="M5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h8.925l-2 2H5v14h14v-6.95l2-2V19q0 .825-.587 1.413T19 21zm4-6v-4.25l9.175-9.175q.3-.3.675-.45t.75-.15q.4 0 .763.15t.662.45L22.425 3q.275.3.425.663T23 4.4t-.137.738t-.438.662L13.25 15zM21.025 4.4l-1.4-1.4zM11 13h1.4l5.8-5.8l-.7-.7l-.725-.7L11 11.575zm6.5-6.5l-.725-.7zl.7.7z"/>
              </svg>
              <span class="text">Comparecientes</span>
            </a>
          </td>
          <td class="text-left" style="width: 5%;">
            <a id="button4" href="¤-add_judge2?select=4" class="btn btn-primary svg_helper">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
              <path fill="currentColor" d="M7.4 17.25h1.875l2.675-4.1l2.7 4.1h1.95l-3.625-5.45L16.3 6.75h-1.875l-2.45 3.8l-2.45-3.8H7.6l3.375 5.075zM12 22q-2.075 0-3.9-.788t-3.175-2.137T2.788 15.9T2 12t.788-3.9t2.137-3.175T8.1 2.788T12 2t3.9.788t3.175 2.137T21.213 8.1T22 12t-.788 3.9t-2.137 3.175t-3.175 2.138T12 22m0-2q3.325 0 5.663-2.337T20 12t-2.337-5.663T12 4T6.337 6.338T4 12t2.338 5.663T12 20m0-8"/>
            </svg>
              <span class="text">Errores</span>
            </a>
          </td>
          <td class="text-left" style="width: 5%;">
            <a id="button5" href="¤-add_judge2?select=5" class="btn btn-primary svg_helper">
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                <path fill="currentColor" d="m10.6 16.2l7.05-7.05l-1.4-1.4l-5.65 5.65l-2.85-2.85l-1.4 1.4zM5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h14q.825 0 1.413.588T21 5v14q0 .825-.587 1.413T19 21zm0-2h14V5H5zM5 5v14z"/>
              </svg>
              <span class="text">Correciones</span>
            </a>
          </td>
          <td class="text-left" style="width: 5%;">
            <a id="button6" href="¤-add_judge2?select=6" class="btn btn-primary svg_helper">
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                <path fill="currentColor" d="m6.5 22l-1-1v-4H2v-2l1.5-2.65V10H2V8h9v2H9.5v2.35L11 15v2H7.5v4zm5.5-2v-2h8V6H2q0-.825.588-1.412T4 4h16q.825 0 1.413.588T22 6v12q0 .825-.587 1.413T20 20z"/>
              </svg>
              <span class="text">Debe decir</span>
            </a>
          </td>
          <td class="text-left" style="width: 5%;">
            <a id="button7" href="¤-add_judge2?select=7" class="btn btn-primary svg_helper">
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                <path fill="currentColor" d="M2 20V4h8l2 2h10v14zm10.2-6l-1.625 1.625l1.4 1.4L16 13l-4.025-4.025l-1.4 1.4L12.2 12H8v2z"/>
              </svg>
              <span class="text">Resolución</span>
            </a>
          </td>
        </tr>
      </table>

      <?php if($select === '1'): ?>
      <form method="post" action="¤-add_judge2?select=<?php echo $select ?>" class="clearfix">
      <div style="padding: 0 3% 3% 3%; ">

          <div style="padding: 5px 10px 15px 20px; border: 2px solid gray;">

            <table class="table">
              <tr>
                <td class="text-center" style="width: 10%;">
                  <label for="act-ofi" class="control-label">Acto:</label>
                  <select class="form-control" name="data-acto">
                <option value="">Seleccionar Dependencia</option>
                <?php  
                $i = 1;
                foreach ($actos as $acto): ?>
                <option value="<?php echo $i ?>">
                <?php echo $acto ?></option>
                <?php 
                ++$i;   
                endforeach; ?>
                </select>
                </td>
                <td class="text-center" style="width: 3%;"></td>
                <td class="text-center" style="width: 5%;">
                  <label for="act-fechreg" class="control-label">Libro:</label>
                  <input type="text" class="form-control" name="data-lib" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off" >
                </td>
              </tr>
            </table>
            <table class="table">
              <tr>
                <td class="text-center" style="width: 10%;">
                  <label for="act-ofi" class="control-label">Entidad:</label>
                  <select type="number" class="form-control" name="data-ent" placeholder="Seleccionar Dependencia" max="200" autocomplete="off" >
                <option value="">Seleccionar Dependencia</option>
                <option value="19">Nuevo León</option>

                </select>
                </td>
                <td class="text-center" style="width: 3%;"></td>
                <td class="text-center" style="width: 5%;">
                  <label for="act-fechreg" class="control-label">Tomo:</label>
                  <input type="text" class="form-control" name="data-tomo" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off" >
                </td>
              </tr>
            </table>
            <table class="table">
              <tr>
                <td class="text-center" style="width: 10%;">
                  <label for="act-ofi" class="control-label">Municipio:</label>
                  <select id="state" type="number" onChange='setMunicipios()' class="form-control" name="data-mun" placeholder="Seleccionar Dependencia" max="200" autocomplete="off" >
                <option value="">Seleccionar Dependencia</option>
                <?php  foreach ($muncipios as $muncipio): ?>
                <option value="<?php echo (int)$muncipio['id'] ?>">
                <?php echo $muncipio['name'] ?></option>
                <?php endforeach; ?>
                </select>
                </td>
                <td class="text-center" style="width: 3%;"></td>
                <td class="text-center" style="width: 5%;">
                  <label for="act-fechreg" class="control-label">Acta:</label>
                  <input type="text" class="form-control" name="data-acta" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off" >
                </td>
              </tr>
            </table>
            <table class="table">
              <tr>
                <td class="text-center" style="width: 10%;">
                  <label for="act-ofi" class="control-label">Oficialia:</label>
                  <select id="oficialias" type="number" class="form-control" name="data-ofi" placeholder="Seleccionar Dependencia" max="200" autocomplete="off" >
                <option value="">Seleccionar Dependencia</option>
                <?php  foreach ($muncipios as $muncipio): ?>
                <option value="<?php echo (int)$muncipio['id'] ?>">
                <?php echo $muncipio['name'] ?></option>
                <?php endforeach; ?>
                </select>
                </td>
                <td class="text-center" style="width: 8%;"></td>
                <td class="text-center" style="width: 5%;">
                  <label for="act-fechreg" class="control-label">Bis:</label>
                  <input type="text" class="form-control" name="data-bis" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off" >
                </td>
              </tr>
            </table>
            <table class="table">
              <tr>
                <td class="text-center" style="width: 5%;">
                  <label for="act-fechreg" class="control-label">Año:</label>
                  <input type="text" class="form-control" name="data-anio" placeholder="" min="1800-01-01" max="2050-01-01" autocomplete="off" >
                </td>
                <td class="text-center" style="width: 8%;"></td>
                <td class="text-center" style="width: 5%;">
                </td>
              </tr>
              
            </table>
          </div>
      </div>
                    <button type="submit" name="¤-add_judge2?select=<?php echo $select ?>" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-saved"></span>Guardar</button>

      </form>

      <?php endif ?>
  </div>


<?php include_once('layouts/footer.php'); ?>
      <script>
    const fullURL = window.location.href;
      // console.log(fullURL)
    if(fullURL.includes("select=1")){
      const button = document.getElementById('button1')
      console.log(button)
      button.classList.add('active')
    }else if(fullURL.includes("select=2")){
      const button = document.getElementById('button2')
      button.classList.add('active')
    }else if(fullURL.includes("select=3")){
      const button = document.getElementById('button3')
      button.classList.add('active')
    }else if(fullURL.includes("select=4")){
      const button = document.getElementById('button4')
      button.classList.add('active')
    }else if(fullURL.includes("select=5")){
      const button = document.getElementById('button5')
      button.classList.add('active')
    }else if(fullURL.includes("select=6")){
      const button = document.getElementById('button6')
      button.classList.add('active')
    }else if(fullURL.includes("select=7")){
      const button = document.getElementById('button7')
      button.classList.add('active')
    }else{
      //       button = getElementById('button1')
      // button.classList.add('active')
    }
      const municipio = document.getElementById('municipio');
      console.log(municipio)
      municipio.disabled  = true
  </script>
