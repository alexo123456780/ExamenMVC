<?php
$pageTitle = 'Editar Categoría - EdiCommer';
$controller = 'categoria';
include __DIR__ . '/../layouts/header.php';
?>

<div class="card fade-in">
    <div class="card-header">
        <h2><i class="fas fa-edit"></i> Editar Categoría</h2>
        <a href="index.php?controller=categoria&action=index" class="btn btn-info">
            <i class="fas fa-arrow-left"></i> Volver al Listado
        </a>
    </div>

    <div class="card-body">
        <form action="index.php?controller=categoria&action=actualizar" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $categoria['iid']; ?>">
            <input type="hidden" name="foto_actual" value="<?php echo htmlspecialchars($categoria['txtfoto'] ?? ''); ?>">

            <div class="grid grid-2">
                <div class="form-group">
                    <label for="nombre">
                        Nombre de la Categoría <span class="required">*</span>
                    </label>
                    <input type="text"
                           id="nombre"
                           name="nombre"
                           class="form-control"
                           value="<?php echo htmlspecialchars($categoria['txtnombre_categoria']); ?>"
                           required
                           autofocus>
                </div>

                <div class="form-group">
                    <label for="foto">
                        Cambiar Foto (Opcional)
                    </label>
                    <input type="file"
                           id="foto"
                           name="foto"
                           class="form-control"
                           accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                    <small style="color: var(--text-secondary); font-size: 0.75rem; margin-top: 0.25rem; display: block;">
                        Formatos: JPG, PNG, GIF, WEBP (Máx. 5MB)
                        <?php if (!empty($categoria['txtfoto'])): ?>
                            <br><strong>Foto actual:</strong> <?php echo basename($categoria['txtfoto']); ?>
                        <?php endif; ?>
                    </small>
                </div>

                <div class="form-group">
                    <label>&nbsp;</label>
                    <div class="checkbox-wrapper">
                        <input type="checkbox"
                               id="activo"
                               name="activo"
                               <?php echo $categoria['bactivo'] ? 'checked' : ''; ?>>
                        <label for="activo" style="margin: 0;">
                            Categoría Activa
                        </label>
                    </div>
                </div>
            </div>

            <div class="btn-group mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar Cambios
                </button>
                <a href="index.php?controller=categoria&action=index" class="btn btn-danger">
                    <i class="fas fa-times"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<?php
$categoriaModel = new Categoria();
$totalProductos = $categoriaModel->tieneProductos($categoria['iid']);
?>

<div class="card mt-3 fade-in" style="background: linear-gradient(135deg, <?php echo $totalProductos > 0 ? '#fef3c7 0%, #fef9c3 100%' : '#d1fae5 0%, #a7f3d0 100%'; ?>); border: none;">
    <div class="card-body">
        <h3 style="margin-bottom: 1rem; color: <?php echo $totalProductos > 0 ? 'var(--warning-color)' : 'var(--success-color)'; ?>;">
            📋 Información de la Categoría
        </h3>
        <div class="grid grid-2">
            <div>
                <p style="color: var(--text-secondary); margin-bottom: 0.5rem;">
                    <strong>ID:</strong> #<?php echo $categoria['iid']; ?>
                </p>
                <p style="color: var(--text-secondary); margin-bottom: 0.5rem;">
                    <strong>Productos Asociados:</strong>
                    <?php if ($totalProductos > 0): ?>
                        <span class="badge badge-warning">
                            <?php echo $totalProductos; ?> producto<?php echo $totalProductos > 1 ? 's' : ''; ?>
                        </span>
                    <?php else: ?>
                        <span class="badge badge-success">
                            Sin productos
                        </span>
                    <?php endif; ?>
                </p>
            </div>
            <div>
                <p style="color: var(--text-secondary); margin-bottom: 0.5rem;">
                    <strong>Creada:</strong> <?php echo date('d/m/Y H:i', strtotime($categoria['created_at'])); ?>
                </p>
                <p style="color: var(--text-secondary); margin-bottom: 0.5rem;">
                    <strong>Última Actualización:</strong> <?php echo date('d/m/Y H:i', strtotime($categoria['updated_at'])); ?>
                </p>
            </div>
        </div>

        <?php if ($totalProductos > 0): ?>
            <div style="margin-top: 1rem; padding: 1rem; background: rgba(255, 255, 255, 0.5); border-radius: var(--radius-md);">
                <p style="margin: 0; color: var(--warning-color); font-weight: 500;">
                    ⚠ Esta categoría tiene productos asociados. No podrá ser eliminada hasta que todos los productos sean eliminados o reasignados a otra categoría.
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
