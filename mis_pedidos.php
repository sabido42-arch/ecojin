<?php
// mis_pedidos.php: muestra la lista de pedidos de la clienta conectada
require_once 'config/conexion.php';

// Guardia: si no ha iniciado sesión la mandamos al login
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

// Solo los pedidos de esta clienta (WHERE id_usuario), del más reciente al más antiguo
$sql = "SELECT id_pedido, fecha, estado, total
FROM pedidos WHERE id_usuario = ? ORDER BY fecha DESC";
$consulta = $pdo->prepare($sql);
$consulta->execute([$_SESSION['id_usuario']]);
$pedidos = $consulta->fetchAll();

require_once 'includes/cabecera.php';
?>
<h1>Mis pedidos</h1>

<?php

// Si no ha realizado ningún pedido muestra un mensaje
if (empty($pedidos)): ?>
    <p class="carrito-vacio">No has realizado ningún pedido.
        <a href="catalogo.php">Ver productos</a>
    </p>
<?php else: ?>
    <!-- Si hay pedidos, los mostramos en una tabla con un enlace "Ver" al detalle -->
    <table class="tabla-carrito">
        <tr>
            <th>Nº pedido</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Total</th>
            <th>Detalle</th>
        </tr>
        <?php foreach ($pedidos as $pedido): ?>
            <!-- Fecha en formato español (date + strtotime) y estado con la primera letra en mayúscula (ucfirst) -->
            <tr>
                <td><?= $pedido['id_pedido'] ?></td>
                <td><?= date('d/m/Y H:i', strtotime($pedido['fecha'])) ?></td>
                <td><span class="estado"><?= ucfirst($pedido['estado']) ?></span></td>
                <td><?= number_format($pedido['total'], 2, ',', '.') ?> €</td>
                <td><a href="detalle_pedido.php?id=<?= $pedido['id_pedido'] ?>">Ver</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
<?php
require_once 'includes/pie.php';
?>