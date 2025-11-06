<?php
$pageTitle = 'Nueva Categoría - EdiCommer';
$controller = 'categoria';
include __DIR__ . '/../layouts/header.php';
?>

<div class="card fade-in">
    <div class="card-header">
        <h2><i class="fas fa-plus-circle"></i> Crear Nueva Categoría</h2>
        <a href="index.php?controller=categoria&action=index" class="btn btn-info">
            <i class="fas fa-arrow-left"></i> Volver al Listado
        </a>
    </div>

    <div class="card-body">
        <form action="index.php?controller=categoria&action=guardar" method="POST" enctype="multipart/form-data">
            <div class="grid grid-2">
                <div class="form-group">
                    <label for="nombre">
                        Nombre de la Categoría <span class="required">*</span>
                    </label>
                    <input type="text"
                           id="nombre"
                           name="nombre"
                           class="form-control"
                           placeholder="Ej: Electrónica, Muebles, Ropa, etc."
                           required
                           autofocus>
                </div>

                <div class="form-group">
                    <label for="foto">
                        Foto de la Categoría (Opcional)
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
                            Categoría Activa
                        </label>
                    </div>
                </div>
            </div>

            <div class="btn-group mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar Categoría
                </button>
                <a href="index.php?controller=categoria&action=index" class="btn btn-danger">
                    <i class="fas fa-times"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card mt-3 fade-in" style="background: linear-gradient(135deg, #e0e7ff 0%, #e0f2fe 100%); border: none;">
    <div class="card-body">
        <h3 style="margin-bottom: 1rem; color: var(--primary-color);">💡 Consejos</h3>
        <ul style="padding-left: 1.5rem; color: var(--text-secondary); line-height: 1.8;">
            <li>Usa nombres descriptivos y claros para tus categorías</li>
            <li>Evita crear categorías duplicadas</li>
            <li>Las categorías inactivas no aparecerán al crear productos</li>
            <li>Puedes agregar una imagen representativa para cada categoría</li>
        </ul>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
