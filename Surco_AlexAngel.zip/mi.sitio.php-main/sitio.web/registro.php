<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuarios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header><h1>Formulario de Registro</h1></header>
<main>
    <form action="procesar_registro.php" method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Apellido:</label>
        <input type="text" name="apellido" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Mensaje:</label>
        <textarea name="mensaje" rows="4" required></textarea>

        <button type="submit">Registrar</button>
    </form>

    <a class="nav-btn" href="./index.php">Volver al Inicio</a>
    <a class="nav-btn" href="get.php?nombre=Alex&edad=25&pais=Argentina">Ir a GET</a>
    <a class="nav-btn" href="ver_registros.php">Ver Registros</a>
</main>
<footer>Mi Sitio</footer>
</body>
</html>
