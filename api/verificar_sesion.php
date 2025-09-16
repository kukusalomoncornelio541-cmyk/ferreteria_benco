<?php
session_start();
header('Content-Type: application/json');

// Depuración: Registrar el estado de la sesión
file_put_contents('debug_session.txt', 'Sesión iniciada: ' . print_r($_SESSION, true) . "\n", FILE_APPEND);

// Verificar si la sesión tiene user_id
if (isset($_SESSION['user_id'])) {
    echo json_encode(['ok' => true, 'user_id' => $_SESSION['user_id']]);
} else {
    echo json_encode(['ok' => false, 'error' => 'No se encontró user_id en la sesión']);
}
?>