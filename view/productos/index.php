<?php
$pageTitle = 'Productos - EdiCommer';
$controller = 'producto';
include __DIR__ . '/../layouts/header.php';
?>

<!-- Statistics -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-box"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo $estadisticas['total_productos'] ?? 0; ?></h3>
            <p>Total Productos</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo $estadisticas['productos_activos'] ?? 0; ?></h3>
            <p>Productos Activos</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-chart-bar"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo number_format($estadisticas['total_stock'] ?? 0); ?></h3>
            <p>Stock Total</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon danger">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="stat-content">
            <h3><?php echo count($stockBajo); ?></h3>
            <p>Stock Bajo</p>
        </div>
    </div>
</div>

<!-- Main Card -->
<div class="card fade-in">
    <div class="card-header">
        <h2><i class="fas fa-box"></i> Lista de Productos</h2>
        <a href="index.php?controller=producto&action=crear" class="btn btn-success">
            <i class="fas fa-plus"></i> Nuevo Producto
        </a>
    </div>

    <div class="card-body">
        <?php if (empty($productos)): ?>
            <div class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-box-open"></i></div>
                <h3>No hay productos registrados</h3>
                <p>Comienza agregando tu primer producto al inventario</p>
                <a href="index.php?controller=producto&action=crear" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Crear Primer Producto
                </a>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $producto): ?>
                            <tr>
                                <td><strong>#<?php echo $producto['iid']; ?></strong></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($producto['txtnombre']); ?></strong>
                                </td>
                                <td>
                                    <span class="badge badge-info">
                                        <?php echo htmlspecialchars($producto['nombre_categoria'] ?? 'Sin categoría'); ?>
                                    </span>
                                </td>
                                <td>
                                    <strong style="color: var(--success-color);">
                                        $<?php echo number_format($producto['dprecio'], 2); ?>
                                    </strong>
                                </td>
                                <td>
                                    <?php if ($producto['istock'] < 10): ?>
                                        <span class="badge badge-danger">
                                            <?php echo $producto['istock']; ?> unidades
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-success">
                                            <?php echo $producto['istock']; ?> unidades
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($producto['bactivo']): ?>
                                        <span class="badge badge-success">Activo</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="index.php?controller=producto&action=ver&id=<?php echo $producto['iid']; ?>"
                                           class="btn btn-info btn-sm"
                                           title="Ver detalles">
                                            <i class="fas fa-eye"></i> Ver
                                        </a>
                                        <a href="index.php?controller=producto&action=editar&id=<?php echo $producto['iid']; ?>"
                                           class="btn btn-warning btn-sm"
                                           title="Editar">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                        <?php if ($producto['bactivo']): ?>
                                            <a href="index.php?controller=producto&action=eliminar&id=<?php echo $producto['iid']; ?>"
                                               class="btn btn-warning btn-sm"
                                               title="Desactivar producto">
                                                <i class="fas fa-ban"></i> Desactivar
                                            </a>
                                        <?php else: ?>
                                            <a href="index.php?controller=producto&action=cambiarEstado&id=<?php echo $producto['iid']; ?>"
                                               class="btn btn-success btn-sm"
                                               title="Reactivar producto">
                                                <i class="fas fa-check-circle"></i> Reactivar
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Stock Bajo Alert -->
<?php if (!empty($stockBajo)): ?>
    <div class="card mt-3 fade-in" style="border-left: 4px solid var(--warning-color);">
        <div class="card-header" style="background: var(--warning-color);">
            <h2><i class="fas fa-exclamation-triangle"></i> Productos con Stock Bajo</h2>
        </div>
        <div class="card-body">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Stock Actual</th>
                            <th>Precio</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stockBajo as $producto): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($producto['txtnombre']); ?></strong></td>
                                <td><?php echo htmlspecialchars($producto['nombre_categoria'] ?? 'Sin categoría'); ?></td>
                                <td>
                                    <span class="badge badge-danger">
                                        <?php echo $producto['istock']; ?> unidades
                                    </span>
                                </td>
                                <td>$<?php echo number_format($producto['dprecio'], 2); ?></td>
                                <td>
                                    <a href="index.php?controller=producto&action=editar&id=<?php echo $producto['iid']; ?>"
                                       class="btn btn-warning btn-sm">
                                        Reabastecer
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
