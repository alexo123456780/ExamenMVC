<?php
$pageTitle = 'Nuevo Producto - EdiCommer';
$controller = 'producto';
include __DIR__ . '/../layouts/header.php';
?>

<div class="card fade-in">
    <div class="card-header">
        <h2><i class="fas fa-plus-circle"></i> Crear Nuevo Producto</h2>
        <a href="index.php?controller=producto&action=index" class="btn btn-info">
            <i class="fas fa-arrow-left"></i> Volver al Listado
        </a>
    </div>

    <div class="card-body">
        <form action="index.php?controller=producto&action=guardar" method="POST" enctype="multipart/form-data">
            <div class="grid grid-2">
                <div class="form-group">
                    <label for="nombre">
                        Nombre del Producto <span class="required">*</span>
                    </label>
                    <input type="text"
                           id="nombre"
                           name="nombre"
                           class="form-control"
                           placeholder="Ej: Laptop Dell Inspiron"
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
                            <option value="<?php echo $categoria['iid']; ?>">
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
                           placeholder="0.00"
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
                           placeholder="1"
                           min="1"
                           value="1"
                           required>
                    <small style="color: var(--text-secondary); font-size: 0.75rem; margin-top: 0.25rem; display: block;">
                        El stock mínimo debe ser 1 unidad
                    </small>
                </div>

                <div class="form-group">
                    <label for="foto">
                        Foto del Producto (Opcional)
                    </label>
                    <input type="file"
                           id="foto"
                           name="foto"
                           class="form-control"
                           accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                    <small style="color: var(--text-secondary); font-size: 0.75rem; margin-top: 0.25rem; display: block;">
                        Formatos: JPG, PNG, GIF, WEBP (Máx. 5MB)
                    </small>
                </div>

                <div class="form-group">
                    <label>&nbsp;</label>
                    <div class="checkbox-wrapper">
                        <input type="checkbox"
                               id="activo"
                               name="activo"
                               checked>
                        <label for="activo" style="margin: 0;">
                            Producto Activo
                        </label>
                    </div>
                </div>
            </div>

            <div class="btn-group mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar Producto
                </button>
                <a href="index.php?controller=producto&action=index" class="btn btn-danger">
                    <i class="fas fa-times"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card mt-3 fade-in" style="background: linear-gradient(135deg, #e0e7ff 0%, #e0f2fe 100%); border: none;">
    <div class="card-body">
        <h3 style="margin-bottom: 1rem; color: var(--primary-color);"><i class="fas fa-info-circle"></i> Información</h3>
        <ul style="padding-left: 1.5rem; color: var(--text-secondary); line-height: 1.8;">
            <li>Todos los campos marcados con <span style="color: var(--danger-color);">*</span> son obligatorios</li>
            <li>El precio debe ser un número mayor a 0</li>
            <li>El stock debe ser un número entero positivo o cero</li>
            <li>La URL de la foto es opcional y debe ser una URL válida</li>
            <li>Los productos inactivos no se mostrarán en el catálogo</li>
        </ul>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
