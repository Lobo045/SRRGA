<?php
require_once('includes/load.php');

$user_id = $_GET['user_id'];
$redirect = $_GET['redirect'];
$msj = $_GET['msj'];

$mensaje=["","La Solicitud ha sido enviado.", "La Solicitud ha sido enviado."];
$tipos = ["","una duplicidad","un oficio de juridico"];

$tipo = $tipos[$msj];

$get_user = get_phone($user_id);
$telefono = $get_user[0]['telefono'];

$url = 'https://graph.facebook.com/v22.0/1117755388079483/messages';
$token = 'EAAeffcF9BDgBRGvmKN8xFOGD9FHRWBqEUxlKpbxd3mdea3bwZCQ1sm9AdeuZCLGBS6vYinyaSvdoQZB8OgdnHyqsUSvKutBKllgYMA8sZCuJ0n7IN7IpMGZBWqxjbVjjSED0WHvuZBTcymiRZCY31HkZBtt8njj6chyusvzvPTAv0ZCDEA4zAin7OUl2ZA1L1tGYPKXgZDZD';

$data = array(
    "messaging_product" => "whatsapp",
    "to" => "{$telefono}", // formato correcto
    "type" => "template",
    "template" => array(
        "name" => "mensaje_a_informatica",
        "language" => array(
            "code" => "es_MX"
        ),
        "components" => array(
            array(
                "type" => "body",
                "parameters" => array(
                    array(
                        "type" => "text",
                        "text" => !empty($tipo) ? strval($tipo) : "N/A"
                    )
                )
            )
        )
    )
);

$data_string = json_encode($data);

$curl = curl_init($url);

curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $data_string);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_HTTPHEADER, array(
    "Authorization: Bearer $token",
    "Content-Type: application/json"
));

$result = curl_exec($curl);

if (curl_errno($curl)) {
    echo 'Curl error: ' . curl_error($curl);
}

curl_close($curl);

echo $result;
echo $telefono;

$session->msg('s',$mensaje[$msj]); 
redirect($redirect);
?>