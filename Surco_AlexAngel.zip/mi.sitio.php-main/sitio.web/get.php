<?php
$nombre = $_GET['nombre'] ?? 'Invitado';
$edad = $_GET['edad'] ?? '0';
$pais = $_GET['pais'] ?? 'Desconocido';

$mensaje = ($edad >= 18) ? "Eres mayor de edad." : "Eres menor de edad.";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>GET Datos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header><h1>Datos Recibidos vía GET</h1></header>
<main>
    <ul>
        <li>Nombre: <?php echo $nombre; ?></li>
        <li>Edad: <?php echo $edad; ?></li>
        <li>País: <?php echo $pais; ?></li>
    </ul>
    <p><?php echo $mensaje; ?></p>

    <a class="nav-btn" href="./index.php">Volver al Inicio</a>
    <a class="nav-btn" href="registro.php">Ir al Registro</a>
    <a class="nav-btn" href="ver_registros.php">Ver Registros</a>
</main>
<footer>Mi Sitio</footer>
</body>
</html>
