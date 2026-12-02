<?php
session_start();
require_once '../config/conexion.php';

// Si ya inició sesión, mandarlo directo a productos
if (isset($_SESSION['id_usuario'])) {
    header("Location: /tecnostock/productos/index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $clave  = $_POST['clave'] ?? '';

    if (empty($correo) || empty($clave)) {
        $error = "Por favor, complete todos los campos.";
    } else {
        // Consulta preparada para buscar al usuario activo
        $stmt = $pdo->prepare("SELECT id_usuario, nombre, correo, clave FROM usuario WHERE correo = :correo AND estado = 1 LIMIT 1");
        $stmt->execute(['correo' => $correo]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($clave, $usuario['clave'])) {
            // Login correcto: guardar datos en sesión
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nombre']     = $usuario['nombre'];
            header("Location: /tecnostock/productos/index.php");
            exit();
        } else {
            $error = "Correo o contraseña incorrectos, o usuario inactivo.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - TecnoStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

<div class="card shadow-sm" style="width: 100%; max-width: 400px;">
    <div class="card-body p-4">
        <h3 class="text-center mb-1 fw-bold">TecnoStock</h3>
        <p class="text-center text-muted mb-4">Control de Inventario</p>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="correo" class="form-label">Correo electrónico</label>
                <input type="email" class="form-control" id="correo" name="correo" required placeholder="admin@tecnostock.cl">
            </div>
            <div class="mb-3">
                <label for="clave" class="form-label">Contraseña</label>
                <input type="password" class="form-control" id="clave" name="clave" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary w-100">Ingresar</button>
        </form>
    </div>
</div>

</body>
</html>