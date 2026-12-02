<?php
require_once '../config/conexion.php';
require_once '../includes/header.php';

$error = '';
$categorias = $pdo->query("SELECT id_categoria, nombre FROM categoria WHERE estado = 1")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo       = trim($_POST['codigo'] ?? '');
    $nombre       = trim($_POST['nombre'] ?? '');
    $id_categoria = (int)($_POST['id_categoria'] ?? 0);
    $descripcion  = trim($_POST['descripcion'] ?? '');
    $precio       = (float)($_POST['precio'] ?? -1);
    $stock_actual = (int)($_POST['stock_actual'] ?? -1);
    $stock_minimo = (int)($_POST['stock_minimo'] ?? -1);

    // Validaciones en servidor (Reglas de negocio)
    if (empty($codigo) || empty($nombre) || $id_categoria <= 0) {
        $error = "Código, nombre y categoría son obligatorios.";
    } elseif ($precio < 0 || $stock_actual < 0 || $stock_minimo < 0) {
        $error = "El precio, stock actual y stock mínimo no pueden ser negativos.";
    } else {
        // Verificar código único
        $check = $pdo->prepare("SELECT id_producto FROM producto WHERE codigo = :codigo");
        $check->execute(['codigo' => $codigo]);
        if ($check->fetch()) {
            $error = "El código '$codigo' ya está registrado en otro producto.";
        } else {
            $sql = "INSERT INTO producto (codigo, nombre, descripcion, precio, stock_actual, stock_minimo, id_categoria) 
                    VALUES (:codigo, :nombre, :descripcion, :precio, :stock_actual, :stock_minimo, :id_categoria)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'codigo'       => $codigo,
                'nombre'       => $nombre,
                'descripcion'  => $descripcion,
                'precio'       => $precio,
                'stock_actual' => $stock_actual,
                'stock_minimo' => $stock_minimo,
                'id_categoria' => $id_categoria
            ]);
            header("Location: index.php");
            exit();
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">Registrar Nuevo Producto</div>
            <div class="card-body">
                <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

                <form method="POST" id="formProducto">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Código Único *</label>
                            <input type="text" name="codigo" class="form-control" required placeholder="Ej: TEC-003">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Nombre del Producto *</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Categoría *</label>
                        <select name="id_categoria" class="form-select" required>
                            <option value="">Seleccione una categoría...</option>
                            <?php foreach ($categorias as $c): ?>
                                <option value="<?= $c['id_categoria'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Precio ($) *</label>
                            <input type="number" step="0.01" min="0" name="precio" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stock Actual *</label>
                            <input type="number" min="0" name="stock_actual" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stock Mínimo *</label>
                            <input type="number" min="0" name="stock_minimo" class="form-control" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar Producto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>