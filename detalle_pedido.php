<?php

// detalle_pedido.php: muestra los detalles del pedido de la clienta conectada
require_once 'config/conexion.php';

// Guardia: si no ha iniciado sesión la mandamos al login
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}


// Cogemos el id de la URL y buscamos el pedido SOLO si es de esta clienta (AND id_usuario)
$id = (int) ($_GET['id'] ?? 0);

$sql = "SELECT id_pedido, fecha, estado, total FROM pedidos 
WHERE id_pedido = ? AND id_usuario = ?";
$consulta = $pdo->prepare($sql);
$consulta->execute([$id, $_SESSION['id_usuario']]);
$pedido = $consulta->fetch();

// Si no existe o no es suyo, la devolvemos a Mis pedidos
if (!$pedido) {
    header('Location: mis_pedidos.php');
    exit;
}
// JOIN: unimos lineas_pedido con productos (ON mismo id_producto) para tener el nombre y la foto
$sql = "SELECT productos.nombre, productos.imagen, lineas_pedido.cantidad,
lineas_pedido.precio FROM lineas_pedido JOIN productos ON 
lineas_pedido.id_producto = productos.id_producto WHERE
lineas_pedido.id_pedido = ?";
$consulta = $pdo->prepare($sql);
$consulta->execute([$id]);

$lineas = $consulta->fetchAll();

require_once 'includes/cabecera.php';
?>

<h1>Pedido nº <?= $pedido['id_pedido'] ?></h1>
<!-- Fecha y hora en formato español y primera letra de Estado en mayúscula-->
<div class="datos-pedido">
    <p>Fecha: <?= date('d/m/Y H:i', strtotime($pedido['fecha'])) ?></p>
    <p>Estado: <span class="estado"><?= ucfirst($pedido['estado']) ?></span></p>
</div>

<!-- Tabla con los productos del pedido -->
<table class="tabla-carrito">
    <tr>
        <th>Producto</th>
        <th>Precio</th>
        <th>Cantidad</th>
        <th>Subtotal</th>
    </tr>
    <!-- El subtotal se calcula aquí: precio × cantidad -->
    <?php foreach ($lineas as $linea): ?>
        <tr>
            <td>
                <img src="assets/img/productos/<?=
                                                htmlspecialchars($linea['imagen']) ?>"
                    alt="<?= htmlspecialchars($linea['nombre']) ?>">
                <?= htmlspecialchars($linea['nombre']) ?>
            </td>
            <td><?= number_format($linea['precio'], 2, ',', '.') ?> €</td>
            <td><?= $linea['cantidad'] ?></td>
            <td><?= number_format($linea['precio'] * $linea['cantidad'], 2, ',', '.') ?> €</td>
        </tr>

    <?php endforeach; ?>

    <!--Muestra el total del pedido-->
    <tr class="fila-total">
        <td colspan="3">Total</td>
        <td><?= number_format($pedido['total'], 2, ',', '.') ?> €</td>
    </tr>
</table>


<!--Enlace para volver a mis pedidos-->
<p class="enlace-cuenta"><a href="mis_pedidos.php">&larr; Volver a mis pedidos</a></p>

<?php
require_once 'includes/pie.php';
?>