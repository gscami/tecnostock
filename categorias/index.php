<?php
require_once '../config/conexion.php';
require_once '../includes/header.php';

$mensaje = '';
$error = '';

// Registrar nueva categoría
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'crear') {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    if (empty($nombre)) {
        $error = "El nombre de la categoría es obligatorio.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO categoria (nombre, descripcion) VALUES (:nombre, :descripcion)");
            $stmt->execute(['nombre' => $nombre, 'descripcion' => $descripcion]);
            $mensaje = "Categoría registrada correctamente.";
        } catch (PDOException $e) {
            $error = "Error: Esa categoría ya existe o hubo un problema en la base de datos.";
        }
    }
}

// Cambiar estado (Activar / Desactivar)
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $stmt = $pdo->prepare("UPDATE categoria SET estado = IF(estado = 1, 0, 1) WHERE id_categoria = :id");
    $stmt->execute(['id' => $id]);
    header("Location: index.php");
    exit();
}

$categorias = $pdo->query("SELECT * FROM categoria ORDER BY id_categoria DESC")->fetchAll();
?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">Nueva Categoría</div>
            <div class="card-body">
                <?php if ($mensaje): ?><div class="alert alert-success py-2"><?= $mensaje ?></div><?php endif; ?>
                <?php if ($error): ?><div class="alert alert-danger py-2"><?= $error ?></div><?php endif; ?>

                <form method="POST">
                    <input type="hidden" name="accion" value="crear">
                    <div class="mb-3">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Guardar Categoría</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Listado de Categorías</div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Estado</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categorias as $cat): ?>
                        <tr>
                            <td><?= $cat['id_categoria'] ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($cat['nombre']) ?></td>
                            <td><?= htmlspecialchars($cat['descripcion']) ?></td>
                            <td>
                                <?php if ($cat['estado'] == 1): ?>
                                    <span class="badge bg-success">Activa</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactiva</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="?toggle=<?= $cat['id_categoria'] ?>" class="btn btn-sm btn-outline-warning">
                                    <?= $cat['estado'] == 1 ? 'Desactivar' : 'Activar' ?>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>