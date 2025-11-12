<?php
require_once 'config.php';
require_once 'session.php';

// Verificar que la petición sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// Obtener datos del formulario
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validar que los campos no estén vacíos
if (empty($email) || empty($password)) {
    header('Location: login.php?error=' . urlencode('Por favor, completa todos los campos'));
    exit;
}

// Validar formato de email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: login.php?error=' . urlencode('El formato del correo electrónico no es válido'));
    exit;
}

try {
    // Buscar usuario por email
    $stmt = $conn->prepare("SELECT id, nombre, email, password FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verificar si el usuario existe y la contraseña es correcta
    if ($usuario && password_verify($password, $usuario['password'])) {
        // Iniciar sesión
        $_SESSION['user_id'] = $usuario['id'];
        $_SESSION['user_nombre'] = $usuario['nombre'];
        $_SESSION['user_email'] = $usuario['email'];
        
        // Redirigir al inicio
        header('Location: index.php');
        exit;
    } else {
        // Credenciales incorrectas
        header('Location: login.php?error=' . urlencode('Correo electrónico o contraseña incorrectos'));
        exit;
    }
} catch (PDOException $e) {
    // Error en la base de datos
    header('Location: login.php?error=' . urlencode('Error al procesar la solicitud. Por favor, intenta nuevamente.'));
    exit;
}
?>

