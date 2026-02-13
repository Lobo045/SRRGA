<?php
if (isset($_GET['select_type'])) {
    echo "El valor de select_type es: " . htmlspecialchars($_GET['select_type']);
} else {
    echo "No se recibió select_type.";
}
?>