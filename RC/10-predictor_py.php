<?php
function prediccionPython($data) {
    $jsonData = json_encode($data);

    $command = 'python predictor.py ' . escapeshellarg($jsonData);

    $output = shell_exec($command);

    return json_decode($output, true)["prediccion"];
}

?>