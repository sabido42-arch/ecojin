<?php

/**
 * productos.php
 * Lista todos los productos de la tienda para la administradora,
 * con su categoría, precio, stock y estado.
 */
require_once 'guardia.php';

$sql = "SELECT productos.id_producto, productos.nombre, categorias.nombre AS categoria,
productos.precio, productos.precio_oferta, productos.stock, productos.activo, productos.imagen FROM productos 
JOIN categorias ON productos.id_categoria = categorias.id_categoria
ORDER BY productos.nombre";

$consulta = $pdo->query($sql);
$productos = $consulta->fetchAll();

require_once 'cabecera.php';
?>
<h1>Productos</h1>
<p class="acciones-panel"><a href="producto_nuevo.php" class="boton">+ Nuevo producto</a></p>

<table class="tabla-carrito">
    <tr>
        <th>Nombre</th>
        <th>Categoría</th>
        <th>Precio</th>
        <th>Precio oferta</th>
        <th>Stock</th>
        <th>Estado</th>
        <th>Acciones</th>
        <th>Imagen</th>
    </tr>
    <?php foreach ($productos as $producto): ?>
        <!-- Una fila por producto; el estado se muestra 
             con un ternario 1 == Activo, 0 = De baja -->
        <tr>
            <td><?= htmlspecialchars($producto['nombre']) ?></td>
            <td><?= htmlspecialchars($producto['categoria']) ?></td>
            <td>
                <?php if ($producto['precio_oferta'] !== null): ?>
                    <del><?= number_format($producto['precio'], 2, ',', '.') ?>
                        €</del><br>
                    <strong><?= number_format($producto['precio_oferta'], 2, ',', '.') ?> €</strong>
                <?php else: ?>
                    <?= number_format($producto['precio'], 2, ',', '.') ?> €
                <?php endif; ?>
            </td>


            <td><?= $producto['stock'] ?></td>
            <td><?= $producto['activo'] == 1 ? 'Activo' : 'De baja' ?></td>
            <td><a href="producto_editar.php?id=<?= $producto['id_producto'] ?>">Editar</a>
                <!--Botón Dar de baja/Reactivar-->
                <form method="post" action="producto_estado.php" class="form-carrito">
                    <input type="hidden" name="id_producto" value="<?= $producto['id_producto'] ?>">
                    <button type="submit"><?= $producto['activo'] == 1 ? 'Dar de baja' : 'Reactivar' ?></button>
                </form>
            </td>
            <td><?php if ($producto['imagen']): ?>
                    <img src="../assets/img/productos/<?= htmlspecialchars($producto['imagen']) ?>"
                        alt="<?= htmlspecialchars($producto['nombre']) ?>" class="miniatura">
                <?php else: ?>
                    Sin Imagen
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once 'pie.php'; ?>