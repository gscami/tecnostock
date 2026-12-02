<?php
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: /tecnostock/auth/login.php");
    exit();
}

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    // Borrado lógico: alterna entre 1 (Activo) y 0 (Desactivado)
    $stmt = $pdo->prepare("UPDATE producto SET estado = IF(estado = 1, 0, 1) WHERE id_producto = :id");
    $stmt->execute(['id' => $id]);
}

header("Location: index.php");
exit();