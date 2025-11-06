<?php
$pageTitle = 'Editar Producto - EdiCommer';
$controller = 'producto';
include __DIR__ . '/../layouts/header.php';
?>

<div class="card fade-in">
    <div class="card-header">
        <h2><i class="fas fa-edit"></i> Editar Producto</h2>
        <a href="index.php?controller=producto&action=index" class="btn btn-info">
            <i class="fas fa-arrow-left"></i> Volver al Listado
        </a>
    </div>

    <div class="card-body">
        <form action="index.php?controller=producto&action=actualizar" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $producto['iid']; ?>">
            <input type="hidden" name="foto_actual" value="<?php echo htmlspecialchars($producto['txtfoto'] ?? ''); ?>">

            <div class="grid grid-2">
                <div class="form-group">
                    <label for="nombre">
                        Nombre del Producto <span class="required">*</span>
                    </label>
                    <input type="text"
                           id="nombre"
                           name="nombre"
                           class="form-control"
                           value="<?php echo htmlspecialchars($producto['txtnombre']); ?>"
                           required
                           autofocus>
                </div>

                <div class="form-group">
                    <label for="categoria">
                        Categoría <span class="required">*</span>
                    </label>
                    <select id="categoria" name="categoria" class="form-control" required>
                        <option value="">-- Seleccione una categoría --</option>
                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?php echo $categoria['iid']; ?>"
                                    <?php echo $categoria['iid'] == $producto['iidcategoria'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($categoria['txtnombre_categoria']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="precio">
                        Precio <span class="required">*</span>
                    </label>
                    <input type="number"
                           id="precio"
                           name="precio"
                           class="form-control"
                           value="<?php echo $producto['dprecio']; ?>"
                           step="0.01"
                           min="0.01"
                           required>
                </div>

                <div class="form-group">
                    <label for="stock">
                        Stock <span class="required">*</span>
                    </label>
                    <input type="number"
                           id="stock"
                           name="stock"
                           class="form-control"
                           value="<?php echo $producto['istock']; ?>"
                           min="1"
                           required>
                    <small style="color: var(--text-secondary); font-size: 0.75rem; margin-top: 0.25rem; display: block;">
                        El stock mínimo debe ser 1 unidad
                    </small>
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
                        <?php if (!empty($producto['txtfoto'])): ?>
                            <br><strong>Foto actual:</strong> <?php echo basename($producto['txtfoto']); ?>
                        <?php endif; ?>
                    </small>
                </div>

                <div class="form-group">
                    <label>&nbsp;</label>
                    <div class="checkbox-wrapper">
                        <input type="checkbox"
                               id="activo"
                               name="activo"
                               <?php echo $producto['bactivo'] ? 'checked' : ''; ?>>
                        <label for="activo" style="margin: 0;">
                            Producto Activo
                        </label>
                    </div>
                </div>
            </div>

            <div class="btn-group mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar Cambios
                </button>
                <a href="index.php?controller=producto&action=ver&id=<?php echo $producto['iid']; ?>" class="btn btn-info">
                    <i class="fas fa-eye"></i> Ver Detalles
                </a>
                <a href="index.php?controller=producto&action=index" class="btn btn-danger">
                    <i class="fas fa-times"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card mt-3 fade-in" style="background: linear-gradient(135deg, #fef3c7 0%, #fef9c3 100%); border: none;">
    <div class="card-body">
        <h3 style="margin-bottom: 1rem; color: var(--warning-color);"> Información del Producto</h3>
        <div class="grid grid-2">
            <div>
                <p style="color: var(--text-secondary); margin-bottom: 0.5rem;">
                    <strong>ID:</strong> #<?php echo $producto['iid']; ?>
                </p>
                <p style="color: var(--text-secondary); margin-bottom: 0.5rem;">
                    <strong>Creado:</strong> <?php echo date('d/m/Y H:i', strtotime($producto['created_at'])); ?>
                </p>
            </div>
            <div>
                <p style="color: var(--text-secondary); margin-bottom: 0.5rem;">
                    <strong>Categoría Actual:</strong> <?php echo htmlspecialchars($producto['nombre_categoria'] ?? 'Sin categoría'); ?>
                </p>
                <p style="color: var(--text-secondary); margin-bottom: 0.5rem;">
                    <strong>Última Actualización:</strong> <?php echo date('d/m/Y H:i', strtotime($producto['updated_at'])); ?>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
