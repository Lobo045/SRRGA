<?php

define('API_URL', 'http://10.144.0.95:8081/ConsultasFC/matrimonio_persona.php');

/******************************
 * FUNCIÓN PARA CONSUMIR ENDPOINT
 ******************************/
function consumirEndpointJSON(array $payload) {
    $ch = curl_init(API_URL);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Accept: application/json',
        ],
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_TIMEOUT        => 30
    ]);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        throw new Exception('Error cURL: ' . curl_error($ch));
    }

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200) {
        throw new Exception("Error HTTP $httpCode: $response");
    }

    return json_decode($response, true);
}

  /******************************
 * PAYLOAD (JSON ENVIADO)
 ******************************/

  if($data_curp != ''){//curp
        $payload = [
        "usuario"=> "FC",
        "pass"=> "Prueba123",
        "tipoConsulta"=> "4",
        "Exacta"=> "0",
        "CURP"=> $data_curp
      ];
      try {
        $resultado = consumirEndpointJSON($payload);

        if($resultado['status'] === 'False'){

          $payload = [
          "usuario"=> "FC",
          "pass"=> "Prueba123",
          "tipoConsulta"=> "3",
          "Exacta"=> "0",
          "CURP"=> $data_curp
          ];

          $resultado = consumirEndpointJSON($payload);

        }

      } catch (Exception $e) {
      echo $e;
      }
  }else{///No Curp
          $payload = [
          "usuario"=> "FC",
          "pass"=> "Prueba123",
          "tipoConsulta"=> "2",
          "Exacta"=> "0",
          "NOMBRE"=> "{$data_name}",
          "PRIMER_APELLIDO"=> "{$data_apt1}", 
          "SEGUNDO_APELLIDO"=> "{$data_apt2}"
          ];
      try {
        $resultado = consumirEndpointJSON($payload);
        $data_curp = $resultado['result'][0]['curp_contrayente2'];

        if($resultado['status'] === 'False'){

            $payload = [
            "usuario"=> "FC",
            "pass"=> "Prueba123",
            "tipoConsulta"=> "1",
            "Exacta"=> "0",
            "NOMBRE"=> "{$data_name}",
            "PRIMER_APELLIDO"=> "{$data_apt1}", 
            "SEGUNDO_APELLIDO"=> "{$data_apt2}"
            ];

          $resultado = consumirEndpointJSON($payload);
          $data_curp = $resultado['result'][0]['curp_contrayente1'];

        }

      } catch (Exception $e) {
      echo $e;
      }
  }  


    $bday = $resultado['result'][0]['FECHA_NACI'];
    $date1=date_create($bday);
    $today = date("d-m-Y");
    $date2=date_create($today);

    $diff=date_diff($date1,$date2);
    $edad =  $diff->format("%y");
  