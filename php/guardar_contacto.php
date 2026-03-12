<?php
/**
 * php/guardar_contacto.php
 */

header('Content-Type: application/json; charset=utf-8');

require_once '../includes/db_conexion.php';

if (!isset($conexion) || !$conexion) {
    echo json_encode(['success' => false, 'message' => 'Error de conexión a la BD.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
    exit;
}

$nombre  = isset($_POST['nombre'])  ? trim($_POST['nombre'])  : '';
$email   = isset($_POST['email'])   ? trim($_POST['email'])   : '';
$mensaje = isset($_POST['mensaje']) ? trim($_POST['mensaje']) : '';

if (empty($nombre) || empty($email) || empty($mensaje)) {
    echo json_encode(['success' => false, 'message' => 'Por favor, completá todos los campos.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'El formato del email no es válido.']);
    exit;
}

$stmt = mysqli_prepare($conexion, "INSERT INTO contactos (nombre, email, mensaje) VALUES (?, ?, ?)");

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Error prepare: ' . mysqli_error($conexion)]);
    exit;
}

mysqli_stmt_bind_param($stmt, 'sss', $nombre, $email, $mensaje);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true, 'message' => '¡Mensaje enviado con éxito! Gracias por contactarnos.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error execute: ' . mysqli_stmt_error($stmt)]);
}

mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>