<?php
require_once '../config/conexion.php';
require_once '../includes/header.php';

// Consultar historial uniendo movimiento, producto y usuario
$sql = "SELECT m.*, p.codigo, p.nombre AS producto_nombre, u.nombre AS usuario_nombre
        FROM movimiento m
        INNER JOIN producto p ON m.id_producto = p.id_producto
        INNER JOIN usuario u ON m.id_usuario = u.id_usuario
        ORDER BY m.fecha_hora DESC";
$movimientos = $pdo->query($sql)->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Historial de Movimientos</h3>
    <a href="registrar.php" class="btn btn-primary"><i class="bi bi-arrow-left-right"></i> Registrar Entrada / Salida</a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Fecha y Hora</th>
                    <th>Tipo</th>
                    <th>Código</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Responsable</th>
                    <th>Observación</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($movimientos)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Aún no hay movimientos registrados.</td></tr>
                <?php endif; ?>

                <?php foreach ($movimientos as $m): ?>
                <tr>
                    <td><?= date('d/m/Y H:i', strtotime($m['fecha_hora'])) ?></td>
                    <td>
                        <?php if ($m['tipo'] === 'ENTRADA'): ?>
                            <span class="badge bg-success"><i class="bi bi-arrow-down-circle"></i> ENTRADA</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark"><i class="bi bi-arrow-up-circle"></i> SALIDA</span>
                        <?php endif; ?>
                    </td>
                    <td class="fw-bold"><?= htmlspecialchars($m['codigo']) ?></td>
                    <td><?= htmlspecialchars($m['producto_nombre']) ?></td>
                    <td class="fw-bold"><?= $m['cantidad'] ?></td>
                    <td><?= htmlspecialchars($m['usuario_nombre']) ?></td>
                    <td class="text-muted small"><?= htmlspecialchars($m['observacion'] ?: '-') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>