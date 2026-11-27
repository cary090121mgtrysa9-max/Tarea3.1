<?php
$nombre = isset($_POST["nombre"]) ? $_POST["nombre"] : "";
$correo = isset($_POST["correo"]) ? $_POST["correo"] : "";

$destinos = isset($_POST["destinos"]) ? $_POST["destinos"] : array();
$actividades = isset($_POST["actividades"]) ? $_POST["actividades"] : array();
$servicios = isset($_POST["servicios"]) ? $_POST["servicios"] : array();

$preciosDestinos = array(
    "Cancún" => 5000,
    "Puerto Vallarta" => 4000,
    "Acapulco" => 3500,
    "Los Cabos" => 6000,
    "Mazatlán" => 3500,
    "Huatulco" => 4000,
    "Puerto Escondido" => 3000
);

$preciosActividades = array(
    "Buceo" => 800,
    "Paseo en lancha" => 500,
    "Visita a zonas arqueológicas" => 600,
    "Senderismo" => 300,
    "Pesca deportiva" => 1000,
    "Recorrido gastronómico" => 700,
    "Visita a museos" => 250
);

$preciosServicios = array(
    "Transporte al aeropuerto" => 500,
    "Desayuno incluido" => 400,
    "Hospedaje de lujo" => 2000,
    "Seguro de viajero" => 300,
    "Renta de automóvil" => 1000,
    "Guía turístico" => 600
);

$totalDestinos = 0;
$totalActividades = 0;
$totalServicios = 0;

// Calcular total de destinos
foreach ($destinos as $destino) {
    $totalDestinos = $totalDestinos + $preciosDestinos[$destino];
}

// Calcular total de actividades
foreach ($actividades as $actividad) {
    $totalActividades = $totalActividades + $preciosActividades[$actividad];
}

// Calcular total de servicios
foreach ($servicios as $servicio) {
    $totalServicios = $totalServicios + $preciosServicios[$servicio];
}

$totalGeneral = $totalDestinos + $totalActividades + $totalServicios;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de tu paquete</title>
    <link rel="stylesheet" href="estilo.css" type="text/css">
</head>
<body>
    <div class="contenido">
        <h1>Resumen de tu paquete turístico</h1>

        <h2>Datos del cliente</h2>

        <p><strong>Nombre:</strong> <?php echo $nombre; ?></p>
        <p><strong>Correo:</strong> <?php echo $correo; ?></p>

        <h2>Destinos seleccionados</h2>

        <?php
        if (count($destinos) > 0) {
            foreach ($destinos as $destino) {
                echo "<p>" . $destino . " - $" . $preciosDestinos[$destino] . "</p>";
            }
        } else {
            echo "<p>No seleccionaste ningún elemento</p>";
        }
        ?>

        <p class="total">Total de destinos: $<?php echo $totalDestinos; ?></p>

        <h2>Actividades seleccionadas</h2>

        <?php
        if (count($actividades) > 0) {
            foreach ($actividades as $actividad) {
                echo "<p>" . $actividad . " - $" . $preciosActividades[$actividad] . "</p>";
            }
        } else {
            echo "<p>No seleccionaste ningún elemento</p>";
        }
        ?>

        <p class="total">Total de actividades: $<?php echo $totalActividades; ?></p>

        <h2>Servicios adicionales</h2>

        <?php
        if (count($servicios) > 0) {
            foreach ($servicios as $servicio) {
                echo "<p>" . $servicio . " - $" . $preciosServicios[$servicio] . "</p>";
            }
        } else {
            echo "<p>No seleccionaste ningún elemento</p>";
        }
        ?>

        <p class="total">Total de servicios: $<?php echo $totalServicios; ?></p>

        <h2>Total general de elementos seleccionados</h2>

        <h1 class="totalGeneral">$<?php echo $totalGeneral; ?> MXN</h1>

        <a href="index.php" class="boton">Regresar al formulario</a>
    </div>
</body>
</html>
