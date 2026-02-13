<?php 
 require_once('includes/load.php');

if (isset($_GET['a_id'])) {
    $a_id = $_GET['a_id'];
    echo "El valor de a_id es: " . htmlspecialchars($a_id);
  }
echo 'hi this is the format sender.php';

$row = sendformats_ofi($a_id); 

// Verificamos si hay resultados
if ($row && count($row) > 0) {
    // Mostramos los datos en una tabla HTML
    echo '<table border="1">';
    echo '<tr>
            <th>ID</th>
            <th>Oficialía</th>
            <th>ID Oficialía</th>
            <th>Formato de Entrega (Tipo de Folio)</th>
            <th>No. de Folios</th>
            <th>Nombre de Formato</th>
            <th>Color de Formato</th>
          </tr>';
   
          
    // Iteramos sobre cada fila y mostramos los datos
    foreach ($row as $data) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($data['id']) . '</td>';
        echo '<td>' . htmlspecialchars($data['place']) . '</td>';
        echo '<td>' . htmlspecialchars($data['oficialia_id']) . '</td>';
        echo '<td>' . htmlspecialchars($data['format_entr']) . '</td>';
        echo '<td>' . htmlspecialchars($data['format_delive']) . '</td>';
        echo '<td>' . htmlspecialchars($data['format_name']) . '</td>';
        echo '<td>' . htmlspecialchars($data['color_type']) . '</td>';
        echo '</tr>';
    }
  
    echo '</table>';
} else {
    // Si no hay resultados i want to belive this is not information classified as information 
    echo 'No se encontraron registros para el ID proporcionado.';
}
/*crear una tabla con los precios de las cosas
 */

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Envio de Formulario X3</title>
    <link rel="stylesheet" href="../0-libs_login/css/designer/bootstrap.min.css">
    <link rel="stylesheet" href="../0-libs_login/css/designer/formatview.css">
</head>
<body>
    <!-- Header -->
    <header class="bg-orange text-white py-3">
        <div class="container">
            <div class="d-flex justify-content-between">
                <div class="logo">
                    <h1></h1>
                </div>
                <nav class="navbar navbar-expand-md">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <a class="nav-link active" href="#">Inicio</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Transparencia</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Servicios</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Contacto</a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mt-5">
        <section>
            <h2>Bienvenido Oficialia No.1 Monterrey </h2>
            <p>Este es un portal para informar y brindar los servicios que ofrece el gobierno federal a los ciudadanos.</p>
        </section>

        <!-- Image Section -->
        <section>
            <img src="https://via.placeholder.com/1200x500" alt="Imagen principal" class="img-fluid rounded">
        </section>
        
        <!-- Services Section -->
        <section class="row mt-5">
            <div class="col-md-4">
                <div class="card">
                    <img src="https://via.placeholder.com/200" class="card-img-top" alt="Servicio 1">
                    <div class="card-body">
                        <h5 class="card-title">Servicio 1</h5>
                        <p class="card-text">Descripción breve del servicio.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <img src="https://via.placeholder.com/200" class="card-img-top" alt="Servicio 2">
                    <div class="card-body">
                        <h5 class="card-title">Servicio 2</h5>
                        <p class="card-text">Descripción breve del servicio.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <img src="https://via.placeholder.com/200" class="card-img-top" alt="Servicio 3">
                    <div class="card-body">
                        <h5 class="card-title">Servicio 3</h5>
                        <p class="card-text">Descripción breve del servicio.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-orange text-white py-3 mt-5">
        <div class="container text-center">
            <p>&copy; 2025 Gobierno de México. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>