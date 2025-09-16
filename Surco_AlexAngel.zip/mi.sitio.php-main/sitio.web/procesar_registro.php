<?php
include 'db.php';

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$email = $_POST['email'];
$mensaje = $_POST['mensaje'];

$sql = "INSERT INTO tp (nombre, apellido, email, mensaje) VALUES ('$nombre', '$apellido', '$email', '$mensaje')";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header><h1>Resultado del Registro</h1></header>
<main>
<?php
if (mysqli_query($conn, $sql)) {
    echo "<p>Datos registrados correctamente.</p>";
} else {
    echo "<p>Error: " . mysqli_error($conn) . "</p>";
}
mysqli_close($conn);
?>
<a class="nav-btn" href="index.html">Volver al Inicio</a>
<a class="nav-btn" href="registro.php">Registrar otro usuario</a>
<a class="nav-btn" href="ver_registros.php">Ver Registros</a>
</main>
<footer>&Mi Sitio</footer>
</body>
</html>
