<?php
require_once '../config/conexion.php';
require_once '../includes/header.php';

$error = '';
// Solo listar productos activos para operar movimientos
$productos = $pdo->query("SELECT id_producto, codigo, nombre, stock_actual FROM producto WHERE estado = 1 ORDER BY nombre ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_producto = (int)($_POST['id_producto'] ?? 0);
    $tipo        = $_POST['tipo'] ?? '';
    $cantidad    = (int)($_POST['cantidad'] ?? 0);
    $observacion = trim($_POST['observacion'] ?? '');
    $id_usuario  = $_SESSION['id_usuario'];

    // Validaciones básicas de negocio
    if ($id_producto <= 0 || !in_array($tipo, ['ENTRADA', 'SALIDA'])) {
        $error = "Seleccione un producto y un tipo de movimiento válido.";
    } elseif ($cantidad <= 0) {
        $error = "La cantidad del movimiento debe ser mayor a cero (no negativa).";
    } else {
        try {
            // Iniciar transacción para asegurar integridad entre movimiento y stock
            $pdo->beginTransaction();

            // Bloquear fila del producto y consultar stock real
            $stmt = $pdo->prepare("SELECT stock_actual, nombre FROM producto WHERE id_producto = :id AND estado = 1 FOR UPDATE");
            $stmt->execute(['id' => $id_producto]);
            $prod = $stmt->fetch();

            if (!$prod) {
                throw new Exception("El producto seleccionado no existe o está desactivado.");
            }

            // Regla de negocio: Una salida no puede dejar el stock bajo cero
            if ($tipo === 'SALIDA' && $cantidad > $prod['stock_actual']) {
                throw new Exception("Stock insuficiente. Stock actual de '{$prod['nombre']}': {$prod['stock_actual']} unidades.");
            }

            // Calcular nuevo stock
            $nuevo_stock = ($tipo === 'ENTRADA') 
                ? $prod['stock_actual'] + $cantidad 
                : $prod['stock_actual'] - $cantidad;

            // 1. Insertar registro de movimiento
            $insert = $pdo->prepare("INSERT INTO movimiento (tipo, cantidad, observacion, id_producto, id_usuario) 
                                     VALUES (:tipo, :cantidad, :observacion, :id_producto, :id_usuario)");
            $insert->execute([
                'tipo'        => $tipo,
                'cantidad'    => $cantidad,
                'observacion' => $observacion,
                'id_producto' => $id_producto,
                'id_usuario'  => $id_usuario
            ]);

            // 2. Actualizar stock del producto automáticamente
            $update = $pdo->prepare("UPDATE producto SET stock_actual = :nuevo_stock WHERE id_producto = :id");
            $update->execute([
                'nuevo_stock' => $nuevo_stock,
                'id'          => $id_producto
            ]);

            $pdo->commit();
            header("Location: index.php");
            exit();

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = $e->getMessage();
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">Registrar Entrada o Salida de Existencias</div>
            <div class="card-body">
                <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

                <form method="POST" id="formMovimiento">
                    <div class="mb-3">
                        <label class="form-label">Producto Activo *</label>
                        <select name="id_producto" id="selectProducto" class="form-select" required>
                            <option value="" data-stock="0">Seleccione un producto...</option>
                            <?php foreach ($productos as $p): ?>
                                <option value="<?= $p['id_producto'] ?>" data-stock="<?= $p['stock_actual'] ?>">
                                    [<?= htmlspecialchars($p['codigo']) ?>] <?= htmlspecialchars($p['nombre']) ?> (Stock actual: <?= $p['stock_actual'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tipo de Movimiento *</label>
                            <select name="tipo" id="tipoMovimiento" class="form-select" required>
                                <option value="ENTRADA">ENTRADA (Sumar stock)</option>
                                <option value="SALIDA">SALIDA (Restar stock)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cantidad *</label>
                            <input type="number" min="1" name="cantidad" id="cantidadMovimiento" class="form-control" required placeholder="Ej: 5">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Observación / Motivo</label>
                        <input type="text" name="observacion" class="form-control" placeholder="Ej: Compra a proveedor, Venta boleta #102, Ajuste...">
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar Movimiento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>