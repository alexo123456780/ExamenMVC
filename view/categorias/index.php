<?php
$pageTitle = 'Categorías - EdiCommer';
$controller = 'categoria';
include __DIR__ . '/../layouts/header.php';
?>

<div class="card fade-in">
    <div class="card-header">
        <h2><i class="fas fa-folder"></i> Lista de Categorías</h2>
        <a href="index.php?controller=categoria&action=crear" class="btn btn-success">
            <i class="fas fa-plus"></i> Nueva Categoría
        </a>
    </div>

    <div class="card-body">
        <?php if (empty($categorias)): ?>
            <div class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-folder-open"></i></div>
                <h3>No hay categorías registradas</h3>
                <p>Las categorías te ayudan a organizar tus productos. Crea tu primera categoría.</p>
                <a href="index.php?controller=categoria&action=crear" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Crear Primera Categoría
                </a>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Productos</th>
                            <th>Estado</th>
                            <th>Fecha de Creación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $categoriaModel = new Categoria();
                        foreach ($categorias as $categoria):
                            $totalProductos = $categoriaModel->tieneProductos($categoria['iid']);
                        ?>
                            <tr>
                                <td><strong>#<?php echo $categoria['iid']; ?></strong></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($categoria['txtnombre_categoria']); ?></strong>
                                </td>
                                <td>
                                    <?php if ($totalProductos > 0): ?>
                                        <span class="badge badge-info">
                                            <?php echo $totalProductos; ?> producto<?php echo $totalProductos > 1 ? 's' : ''; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">
                                            Sin productos
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($categoria['bactivo']): ?>
                                        <span class="badge badge-success">Activa</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Inactiva</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($categoria['created_at'])); ?>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="index.php?controller=categoria&action=editar&id=<?php echo $categoria['iid']; ?>"
                                           class="btn btn-warning btn-sm"
                                           title="Editar">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                        <?php if ($totalProductos == 0): ?>
                                            <a href="index.php?controller=categoria&action=eliminar&id=<?php echo $categoria['iid']; ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('¿Está seguro de eliminar esta categoría?')"
                                               title="Eliminar">
                                                <i class="fas fa-trash"></i> Eliminar
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-danger btn-sm"
                                                    disabled
                                                    title="No se puede eliminar porque tiene productos asociados">
                                                <i class="fas fa-lock"></i> Eliminar
                                            </button>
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

<div class="card mt-3 fade-in" style="background: linear-gradient(135deg, #e0e7ff 0%, #e0f2fe 100%); border: none;">
    <div class="card-body">
        <h3 style="margin-bottom: 1rem; color: var(--primary-color);"> Información sobre Categorías</h3>
        <ul style="padding-left: 1.5rem; color: var(--text-secondary); line-height: 1.8;">
            <li>Las categorías te permiten organizar y clasificar tus productos</li>
            <li>No puedes eliminar una categoría que tenga productos asociados</li>
            <li>Primero debes eliminar todos los productos de una categoría antes de eliminarla</li>
            <li>Las categorías inactivas no aparecerán al crear o editar productos</li>
            <li>Puedes tener múltiples categorías para organizar mejor tu inventario</li>
        </ul>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
