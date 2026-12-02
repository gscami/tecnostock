<?php
require_once '../config/conexion.php';
require_once '../includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM producto WHERE id_producto = :id");
$stmt->execute(['id' => $id]);
$producto = $stmt->fetch();

if (!$producto) {
    header("Location: index.php");
    exit();
}

$error = '';
$categorias = $pdo->query("SELECT id_categoria, nombre FROM categoria WHERE estado = 1")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre       = trim($_POST['nombre'] ?? '');
    $id_categoria = (int)($_POST['id_categoria'] ?? 0);
    $descripcion  = trim($_POST['descripcion'] ?? '');
    $precio       = (float)($_POST['precio'] ?? -1);
    $stock_actual = (int)($_POST['stock_actual'] ?? -1);
    $stock_minimo = (int)($_POST['stock_minimo'] ?? -1);

    if (empty($nombre) || $id_categoria <= 0) {
        $error = "Nombre y categoría son obligatorios.";
    } elseif ($precio < 0 || $stock_actual < 0 || $stock_minimo < 0) {
        $error = "Los valores numéricos no pueden ser negativos.";
    } else {
        $sql = "UPDATE producto 
                SET nombre = :nombre, descripcion = :descripcion, precio = :precio, 
                    stock_actual = :stock_actual, stock_minimo = :stock_minimo, id_categoria = :id_categoria 
                WHERE id_producto = :id";
        $update = $pdo->prepare($sql);
        $update->execute([
            'nombre'       => $nombre,
            'descripcion'  => $descripcion,
            'precio'       => $precio,
            'stock_actual' => $stock_actual,
            'stock_minimo' => $stock_minimo,
            'id_categoria' => $id_categoria,
            'id'           => $id
        ]);
        header("Location: index.php");
        exit();
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">Editar Producto: <?= htmlspecialchars($producto['codigo']) ?></div>
            <div class="card-body">
                <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

                <form method="POST" id="formProducto">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Código (No editable)</label>
                            <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($producto['codigo']) ?>" disabled>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Nombre del Producto *</label>
                            <input type="text" name="nombre" class="form-control" required value="<?= htmlspecialchars($producto['nombre']) ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Categoría *</label>
                        <select name="id_categoria" class="form-select" required>
                            <?php foreach ($categorias as $c): ?>
                                <option value="<?= $c['id_categoria'] ?>" <?= $c['id_categoria'] == $producto['id_categoria'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Precio ($) *</label>
                            <input type="number" step="0.01" min="0" name="precio" class="form-control" required value="<?= $producto['precio'] ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stock Actual *</label>
                            <input type="number" min="0" name="stock_actual" class="form-control" required value="<?= $producto['stock_actual'] ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stock Mínimo *</label>
                            <input type="number" min="0" name="stock_minimo" class="form-control" required value="<?= $producto['stock_minimo'] ?>">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar Producto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>