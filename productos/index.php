<?php
require_once '../config/conexion.php';
require_once '../includes/header.php';

$busqueda = trim($_GET['buscar'] ?? '');
$cat_filtro = $_GET['categoria'] ?? '';

// Construir consulta dinámica segura
$sql = "SELECT p.*, c.nombre AS categoria_nombre 
        FROM producto p 
        INNER JOIN categoria c ON p.id_categoria = c.id_categoria 
        WHERE 1=1";
$params = [];

if ($busqueda !== '') {
    $sql .= " AND (p.nombre LIKE :busqueda OR p.codigo LIKE :busqueda)";
    $params['busqueda'] = "%$busqueda%";
}

if ($cat_filtro !== '') {
    $sql .= " AND p.id_categoria = :categoria";
    $params['categoria'] = $cat_filtro;
}

$sql .= " ORDER BY p.estado DESC, p.id_producto DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$productos = $stmt->fetchAll();

$categorias = $pdo->query("SELECT id_categoria, nombre FROM categoria WHERE estado = 1")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Catálogo de Productos</h3>
    <a href="crear.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo Producto</a>
</div>

<!-- Buscador por nombre, código o categoría -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre o código..." value="<?= htmlspecialchars($busqueda) ?>">
            </div>
            <div class="col-md-4">
                <select name="categoria" class="form-select">
                    <option value="">Todas las categorías</option>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= $c['id_categoria'] ?>" <?= $cat_filtro == $c['id_categoria'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100"><i class="bi bi-search"></i> Buscar</button>
                <a href="index.php" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de productos -->
<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Código</th>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Stock Actual</th>
                    <th>Stock Mín.</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($productos)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">No se encontraron productos.</td></tr>
                <?php endif; ?>

                <?php foreach ($productos as $p): 
                    $bajo_stock = ($p['stock_actual'] < $p['stock_minimo']) && $p['estado'] == 1;
                ?>
                <tr class="<?= $bajo_stock ? 'table-danger' : '' ?>">
                    <td class="fw-bold"><?= htmlspecialchars($p['codigo']) ?></td>
                    <td>
                        <?= htmlspecialchars($p['nombre']) ?>
                        <?php if ($bajo_stock): ?>
                            <span class="badge bg-danger ms-1"><i class="bi bi-exclamation-triangle-fill"></i> Bajo Stock</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($p['categoria_nombre']) ?></td>
                    <td>$<?= number_format($p['precio'], 0, ',', '.') ?></td>
                    <td class="fw-bold"><?= $p['stock_actual'] ?></td>
                    <td><?= $p['stock_minimo'] ?></td>
                    <td>
                        <?php if ($p['estado'] == 1): ?>
                            <span class="badge bg-success">Activo</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Desactivado</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="editar.php?id=<?= $p['id_producto'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="desactivar.php?id=<?= $p['id_producto'] ?>" class="btn btn-sm btn-outline-danger" title="Activar/Desactivar" onclick="return confirm('¿Cambiar el estado de este producto?')">
                            <i class="bi bi-power"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>