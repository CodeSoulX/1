<?php
ob_start();
?>

<div class="container-main">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="titulo-seccion">
            <i class="bi bi-search"></i> Resultados de Búsqueda
        </h1>
        <a href="index.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>

    <p class="text-muted">Resultados para: <strong><?php echo htmlspecialchars($termino); ?></strong></p>

    <!-- Buscador -->
    <form method="GET" action="index.php" class="buscador">
        <input type="hidden" name="accion" value="buscar">
        <input type="text" name="busqueda" class="form-control" placeholder="Buscar productos..." value="<?php echo htmlspecialchars($termino); ?>">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-search"></i> Buscar
        </button>
        <a href="index.php" class="btn btn-secondary">
            <i class="bi bi-arrow-counterclockwise"></i> Limpiar
        </a>
    </form>

    <!-- Tabla de Productos -->
    <div class="tabla-productos">
        <?php if ($productos && $productos->num_rows > 0): ?>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Fecha Creación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($producto = $productos->fetch_assoc()): ?>
                        <tr>
                            <td><strong>#<?php echo $producto['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                            <td><?php echo htmlspecialchars(substr($producto['descripcion'], 0, 30)); ?><?php echo strlen($producto['descripcion']) > 30 ? '...' : ''; ?></td>
                            <td>
                                <span class="badge badge-info"><?php echo htmlspecialchars($producto['categoria']); ?></span>
                            </td>
                            <td>$<?php echo number_format($producto['precio'], 2); ?></td>
                            <td>
                                <?php 
                                $cantidad = $producto['cantidad'];
                                if ($cantidad <= 5 && $cantidad > 0) {
                                    echo '<span class="badge badge-warning">' . $cantidad . '</span>';
                                } elseif ($cantidad == 0) {
                                    echo '<span class="badge badge-danger">Agotado</span>';
                                } else {
                                    echo '<span class="badge badge-success">' . $cantidad . '</span>';
                                }
                                ?>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($producto['fecha_creacion'])); ?></td>
                            <td>
                                <a href="index.php?accion=editar&id=<?php echo $producto['id']; ?>" class="btn btn-editar">
                                    <i class="bi bi-pencil-square"></i> Editar
                                </a>
                                <button type="button" class="btn btn-eliminar" onclick="confirmarEliminar(<?php echo $producto['id']; ?>, '<?php echo addslashes($producto['nombre']); ?>')">
                                    <i class="bi bi-trash"></i> Eliminar
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-warning" role="alert">
                <i class="bi bi-exclamation-triangle"></i> No se encontraron productos con el término "<strong><?php echo htmlspecialchars($termino); ?></strong>"
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$contenido = ob_get_clean();
require_once __DIR__ . '/../layout.php';
?>
