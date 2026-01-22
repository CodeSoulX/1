<?php
ob_start();
?>

<div class="container-main">
    <div class="d-flex align-items-center mb-4">
        <a href="index.php" class="btn btn-secondary mr-3">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
        <h1 class="titulo-seccion m-0" style="border: none; padding-bottom: 0;">
            <i class="bi bi-plus-circle"></i> Crear Nuevo Producto
        </h1>
    </div>

    <form method="POST" action="index.php?accion=guardar" class="form-crear">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="nombre">Nombre del Producto *</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required placeholder="Ej: Laptop">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="categoria">Categoría *</label>
                    <select class="form-control" id="categoria" name="categoria" required>
                        <option value="">-- Selecciona una categoría --</option>
                        <option value="Electrónica">Electrónica</option>
                        <option value="Ropa">Ropa</option>
                        <option value="Alimentos">Alimentos</option>
                        <option value="Libros">Libros</option>
                        <option value="Hogar">Hogar</option>
                        <option value="Deportes">Deportes</option>
                        <option value="Otros">Otros</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="4" placeholder="Describe el producto..."></textarea>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="precio">Precio Unitario ($) *</label>
                    <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0" required placeholder="0.00">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="cantidad">Cantidad en Stock *</label>
                    <input type="number" class="form-control" id="cantidad" name="cantidad" min="0" required placeholder="0">
                </div>
            </div>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-crear">
                <i class="bi bi-check-circle"></i> Guardar Producto
            </button>
            <a href="index.php" class="btn btn-secondary">
                <i class="bi bi-x-circle"></i> Cancelar
            </a>
        </div>
    </form>
</div>

<?php
$contenido = ob_get_clean();
require_once __DIR__ . '/../layout.php';
?>
