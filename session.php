<?php
// session.php - Manejo de sesiones
session_start();

// Función para verificar si el usuario está logueado
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_email']);
}

// Función para obtener el ID del usuario
function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

// Función para obtener el nombre del usuario
function getUserName() {
    return $_SESSION['user_nombre'] ?? null;
}

// Función para obtener el email del usuario
function getUserEmail() {
    return $_SESSION['user_email'] ?? null;
}

// Función para requerir login (redirige si no está logueado)
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}
?>

