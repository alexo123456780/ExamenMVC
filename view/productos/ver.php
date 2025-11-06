<?php
$pageTitle = 'Detalles del Producto - EdiCommer';
$controller = 'producto';
include __DIR__ . '/../layouts/header.php';
?>

<div class="card fade-in">
    <div class="card-header">
        <h2><i class="fas fa-eye"></i> Detalles del Producto</h2>
        <div class="btn-group">
            <a href="index.php?controller=producto&action=editar&id=<?php echo $producto['iid']; ?>" class="btn btn-warning">
                <i class="fas fa-edit"></i> Editar
            </a>
            <a href="index.php?controller=producto&action=index" class="btn btn-info">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="details-grid">
            <div class="detail-item">
                <label>ID del Producto</label>
                <div class="value">#<?php echo $producto['iid']; ?></div>
            </div>

            <div class="detail-item">
                <label>Nombre</label>
                <div class="value"><?php echo htmlspecialchars($producto['txtnombre']); ?></div>
            </div>

            <div class="detail-item">
                <label>Categoría</label>
                <div class="value">
                    <span class="badge badge-info">
                        <?php echo htmlspecialchars($producto['nombre_categoria'] ?? 'Sin categoría'); ?>
                    </span>
                </div>
            </div>

            <div class="detail-item">
                <label>Precio</label>
                <div class="value" style="color: var(--success-color);">
                    $<?php echo number_format($producto['dprecio'], 2); ?>
                </div>
            </div>

            <div class="detail-item">
                <label>Stock Disponible</label>
                <div class="value">
                    <?php if ($producto['istock'] < 10): ?>
                        <span class="badge badge-danger">
                            <?php echo $producto['istock']; ?> unidades ⚠
                        </span>
                    <?php else: ?>
                        <span class="badge badge-success">
                            <?php echo $producto['istock']; ?> unidades
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-item">
                <label>Estado</label>
                <div class="value">
                    <?php if ($producto['bactivo']): ?>
                        <span class="badge badge-success">✓ Activo</span>
                    <?php else: ?>
                        <span class="badge badge-danger">✕ Inactivo</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="detail-item">
                <label>Fecha de Creación</label>
                <div class="value"><?php echo date('d/m/Y H:i:s', strtotime($producto['created_at'])); ?></div>
            </div>

            <div class="detail-item">
                <label>Última Actualización</label>
                <div class="value"><?php echo date('d/m/Y H:i:s', strtotime($producto['updated_at'])); ?></div>
            </div>
        </div>

        <?php if (!empty($producto['txtfoto'])): ?>
            <div class="mt-4">
                <label style="display: block; margin-bottom: 1rem; font-weight: 600; color: var(--text-primary);">
                    Imagen del Producto
                </label>
                <div style="text-align: center; padding: 2rem; background: var(--light-color); border-radius: var(--radius-md);">
                    <img src="<?php echo htmlspecialchars($producto['txtfoto']); ?>"
                         alt="<?php echo htmlspecialchars($producto['txtnombre']); ?>"
                         style="max-width: 100%; max-height: 400px; border-radius: var(--radius-md); box-shadow: var(--shadow-lg);"
                         onerror="this.parentElement.innerHTML='<p style=\'color: var(--text-secondary);\'>❌ Imagen no disponible</p>'">
                </div>
            </div>
        <?php endif; ?>

        <div class="btn-group mt-4">
            <a href="index.php?controller=producto&action=editar&id=<?php echo $producto['iid']; ?>" class="btn btn-warning">
                <i class="fas fa-edit"></i> Editar Producto
            </a>
            <a href="index.php?controller=producto&action=eliminar&id=<?php echo $producto['iid']; ?>"
               class="btn btn-danger"
               onclick="return confirm('¿Está seguro de eliminar este producto?\n\nEsta acción no se puede deshacer.')">
                <i class="fas fa-trash"></i> Eliminar Producto
            </a>
            <a href="index.php?controller=producto&action=index" class="btn btn-info">
                <i class="fas fa-arrow-left"></i> Volver al Listado
            </a>
        </div>
    </div>
</div>

<!-- Valor Total en Inventario -->
<div class="card mt-3 fade-in" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border: none;">
    <div class="card-body">
        <h3 style="margin-bottom: 1rem; color: var(--success-color);"> Información de Inventario</h3>
        <div class="grid grid-2">
            <div>
                <p style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 0.25rem;">
                    Valor Unitario
                </p>
                <p style="font-size: 1.5rem; font-weight: 700; color: var(--success-color); margin: 0;">
                    $<?php echo number_format($producto['dprecio'], 2); ?>
                </p>
            </div>
            <div>
                <p style="color: var(--text-secondary); font-size: 0.875rem; margin-bottom: 0.25rem;">
                    Valor Total en Inventario
                </p>
                <p style="font-size: 1.5rem; font-weight: 700; color: var(--success-color); margin: 0;">
                    $<?php echo number_format($producto['dprecio'] * $producto['istock'], 2); ?>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
