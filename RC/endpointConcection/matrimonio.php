<?php

define('API_URL', 'http://10.144.0.95:8081/ConsultasFC/matrimonio_persona.php');

function consumirEndpointJSON(array $payload) {
    $ch = curl_init(API_URL);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'Accept: application/json'],
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_TIMEOUT        => 30
    ]);

    $response = curl_exec($ch);
    if (curl_errno($ch)) throw new Exception('Error cURL: ' . curl_error($ch));

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200) throw new Exception("Error HTTP $httpCode: $response");

    return json_decode($response, true);
}

/******************************
 * BÚSQUEDA CON FALLBACK POR tipoConsulta
 ******************************/
function buscarPersonaConFallback(array $basePayload, array $tiposConsulta): ?array {
    foreach ($tiposConsulta as $tipo) {
        $payload = array_merge($basePayload, ['tipoConsulta' => $tipo]);
        $resultado = consumirEndpointJSON($payload);

        // Si encontró resultado, lo retorna inmediatamente
        if (($resultado['status'] ?? 'False') !== 'False') {
            return $resultado;
        }
    }

    return null; // No encontrado con ningún criterio
}

/******************************
 * CREDENCIALES BASE
 ******************************/
$credenciales = [
    'usuario' => 'FC',
    'pass'    => 'Prueba123',
    'Exacta'  => '0',
];

/******************************
 * LÓGICA PRINCIPAL
 ******************************/
if ($data_curp != '') {
    // Con CURP: intenta tipo 4 primero, luego tipo 3
    $resultado = buscarPersonaConFallback(
        array_merge($credenciales, ['CURP' => $data_curp]),
        ['4', '3']  // ← Agrega más tipos aquí si necesitas más fallbacks
    );

} else {
    // Sin CURP: intenta tipo 2 primero, luego tipo 1
    $resultado = buscarPersonaConFallback(
        array_merge($credenciales, [
            'NOMBRE'          => $data_name,
            'PRIMER_APELLIDO' => $data_apt1,
            'SEGUNDO_APELLIDO'=> $data_apt2,
        ]),
        ['2', '1']  // ← Agrega más tipos aquí si necesitas más fallbacks
    );

    // Extrae CURP del resultado según qué tipo respondió
    $data_curp = $resultado['result'][0]['curp_contrayente2'] 
              ?? $resultado['result'][0]['curp_contrayente1'] 
              ?? null;
}

/******************************
 * VERIFICACIÓN Y CÁLCULO DE EDAD
 ******************************/
if ($resultado === null) {
    throw new Exception('Persona no encontrada con ningún criterio de búsqueda.');
}

$bday  = $resultado['result'][0]['FECHA_NACI'];
$date1 = date_create($bday);
$date2 = date_create(date('d-m-Y'));
$edad  = date_diff($date1, $date2)->format('%y');