<?php

// carrito.php: muestra la cesta con precios, subtotales y total
require_once 'config/conexion.php';

// Cogemos la cesta de la sesión (o vacía) y preparamos las líneas y el total
$carrito = $_SESSION['carrito'] ?? [];
$lineas = [];
$total = 0;

// Recorremos la cesta y buscamos cada producto en la BD (el precio siempre sale de la BD)
foreach ($carrito as $id => $cantidad) {
    $sql = "SELECT id_producto, nombre, precio, precio_oferta, imagen FROM productos 
    WHERE id_producto= ? AND activo = 1";
    $consulta = $pdo->prepare($sql);
    $consulta->execute([$id]);

    $producto = $consulta->fetch();

    // Si el producto existe, calculamos su subtotal y lo sumamos al total
    if ($producto) {
        // Si el producto está en oferta, cobramos el preicio de oferta
        if ($producto['precio_oferta'] !== null) {
            $producto['precio'] = $producto['precio_oferta'];
        }
        $producto['cantidad'] = $cantidad;
        $producto['subtotal'] = $producto['precio'] * $cantidad;
        $total +=

            $producto['subtotal'];
        $lineas[] = $producto;
    }
}

require_once 'includes/cabecera.php';
?>
<h1>Tu carrito</h1>

<!--Si el carrito está vacío, sale un aviso y un enlace "ver productos"-->
<?php
if (empty($lineas)): ?>
    <p class="carrito-vacio">Tu carrito está vacio.
        <a href="catalogo.php">Ver productos</a>
    </p>
<?php else: ?>
    <!--Si hay productos en el carrito los muestra: imagen, nombre, precio, cantidad y subtotal-->
    <table class="tabla-carrito">
        <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
        </tr>
        <?php foreach ($lineas as $linea): ?>
            <tr>
                <td>
                    <img src="assets/img/productos/<?=
                                                    htmlspecialchars($linea['imagen']) ?>"
                        alt="<?= htmlspecialchars($linea['nombre']) ?>">
                    <?= htmlspecialchars($linea['nombre']) ?>
                </td>
                <td><?= number_format($linea['precio'], 2, ',', '.') ?> €</td>
                <td>

                    <!-- Botones para modificar el carrito, sumar, restar o quitar un producto-->
                    <form method="post" action="actualizar_carrito.php" class="form-cantidad">
                        <input type="hidden" name="id_producto" value="<?= $linea['id_producto'] ?>">

                        <button type="submit" name="accion" value="restar" title="Quitar uno">−</button>
                        <span class="cantidad"><?= $linea['cantidad'] ?></span>

                        <button type="submit" name="accion" value="sumar" title="Añadir uno">+</button>

                        <button type="submit" name="accion" value="quitar" title="Eliminar del carrito"
                            class="boton-papelera">🗑️</button>

                    </form>
                </td>
                <td><?= number_format($linea['subtotal'], 2, ',', '.') ?> €</td>
            </tr>
        <?php endforeach; ?>

        <!-- Muestra el total de todos los productos incluidos en el carrito -->
        <tr class="fila-total">
            <td colspan="3">Total</td>
            <td><?= number_format($total, 2, ',', '.') ?> €</td>
        </tr>
    </table>
    <!-- Botones para seguir comprando o comenzar el pedido -->
    <div class="acciones-carrito">
        <a href="catalogo.php" class="boton boton-secundario">Seguir comprando</a>
        <form method="post" action="hacer_pedido.php" class="form-carrito">
            <button type="submit">Comenzar pedido</button>
        </form>
    </div>

<?php endif; ?>


<?php
require_once 'includes/pie.php';
?>