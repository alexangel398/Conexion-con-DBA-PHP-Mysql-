<?php
$host = "sql311.infinityfree.com";   // Host 
$user = "if0_39314340";              // Usuario MySQL
$pass = "Gb9ZgVewXQM1V7";                // contrasenia
$db   = "if0_39314340_utn";          // Base de datos

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("❌ Error de conexión: " . mysqli_connect_error());
} else {
    echo "✅ Conexión exitosa a la base de datos.";
}
?>
