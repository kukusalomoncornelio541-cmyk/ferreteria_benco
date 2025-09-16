<?php
session_start();
require '../db_config.php';
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'No autenticado']);
    exit;
}
$stmt = $conn->prepare("SELECT nombre, email FROM usuarios WHERE id_usuario = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$datos = $stmt->get_result()->fetch_assoc();
echo json_encode(['success' => true, 'datos' => $datos]);
$conn->close();
?>