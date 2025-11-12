<?php
$host = "localhost";
$user = "root";
$pass = "root";   // ← tu contraseña
$db   = "edurecursos_db";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "✅ Conectado correctamente a la BD";
} catch(PDOException $e) {
    die("Error en la conexión: " . $e->getMessage());
}
?>
