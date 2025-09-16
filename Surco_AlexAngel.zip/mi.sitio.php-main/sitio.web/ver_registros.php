<?php
include __DIR__ . '/db.php';


$sql = "SELECT * FROM tp ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Registros</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header><h1>Registros de Usuarios</h1></header>
<main>
<?php if(mysqli_num_rows($result) > 0): ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Email</th>
            <th>Mensaje</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nombre']; ?></td>
            <td><?php echo $row['apellido']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['mensaje']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
<?php else: ?>
    <p>No hay registros aún.</p>
<?php endif; ?>
<a class="nav-btn" href="./index.php">Volver al Inicio</a>
<a class="nav-btn" href="registro.php">Registrar Usuario</a>
<a class="nav-btn" href="get.php?nombre=Alex&edad=25&pais=Argentina">Ir a GET</a>
</main>
<footer>Mi Sitio</footer>
</body>
</html>
