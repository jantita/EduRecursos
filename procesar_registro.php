<?php
require_once 'config.php';
require_once 'session.php';

// Verificar que la petición sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registro.php');
    exit;
}

// Obtener datos del formulario
$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Validar que los campos no estén vacíos
if (empty($nombre) || empty($email) || empty($password) || empty($confirm_password)) {
    header('Location: registro.php?error=' . urlencode('Por favor, completa todos los campos'));
    exit;
}

// Validar formato de email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: registro.php?error=' . urlencode('El formato del correo electrónico no es válido'));
    exit;
}

// Validar que las contraseñas coincidan
if ($password !== $confirm_password) {
    header('Location: registro.php?error=' . urlencode('Las contraseñas no coinciden'));
    exit;
}

// Validar longitud mínima de contraseña
if (strlen($password) < 6) {
    header('Location: registro.php?error=' . urlencode('La contraseña debe tener al menos 6 caracteres'));
    exit;
}

// Validar longitud del nombre
if (strlen($nombre) < 2) {
    header('Location: registro.php?error=' . urlencode('El nombre debe tener al menos 2 caracteres'));
    exit;
}

try {
    // Verificar si el email ya existe
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        header('Location: registro.php?error=' . urlencode('Este correo electrónico ya está registrado'));
        exit;
    }

    // Hash de la contraseña
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insertar nuevo usuario
    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$nombre, $email, $password_hash]);

    // Registro exitoso
    header('Location: login.php?success=' . urlencode('Registro exitoso. Ahora puedes iniciar sesión.'));
    exit;

} catch (PDOException $e) {
    // Error en la base de datos
    if ($e->getCode() == 23000) {
        // Error de duplicado (aunque ya lo verificamos, por si acaso)
        header('Location: registro.php?error=' . urlencode('Este correo electrónico ya está registrado'));
    } else {
        header('Location: registro.php?error=' . urlencode('Error al procesar el registro. Por favor, intenta nuevamente.'));
    }
    exit;
}
?>

