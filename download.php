<?php
require_once 'session.php';
requireLogin();

if (isset($_GET['file'])) {
    $fileName = basename($_GET['file']); // Sanitize the file name
    $filePath = __DIR__ . '/documentos/private_files/' . $fileName;

    if (file_exists($filePath)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    } else {
        http_response_code(404);
        die('Archivo no encontrado.');
    }
} else {
    http_response_code(400);
    die('Solicitud no válida.');
}
