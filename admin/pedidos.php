<?php

/**
 * pedidos.php
 * Lista todos los pedidos de todos los clientes para la administradora.
 */
require_once 'guardia.php';

// Los 4 estados que admite la columna estado (ENUM) de la tabla pedidos
$estados = ['pendiente', 'preparado', 'entregado', 'cancelado'];

$sql = "SELECT pedidos.id_pedido, pedidos.fecha, pedidos.total, pedidos.estado,
usuarios.nombre, usuarios.apellidos FROM pedidos JOIN usuarios ON pedidos.id_usuario = usuarios.id_usuario
ORDER BY pedidos.fecha DESC";

$consulta = $pdo->query($sql);
$pedidos = $consulta->fetchAll();

require_once 'cabecera.php';
?>
<h1>Pedidos</h1>

<table class="tabla-carrito">
    <tr>
        <th>Nº pedido</th>
        <th>Fecha</th>
        <th>Cliente</th>
        <th>Total</th>
        <th>Estado</th>
    </tr>
    <?php foreach ($pedidos as $pedido): ?>
        <tr>
            <td><?= $pedido['id_pedido'] ?></td>
            <td><?= date('d/m/Y H:i', strtotime($pedido['fecha'])) ?></td>
            <td><?= htmlspecialchars($pedido['nombre']) . ' ' . htmlspecialchars($pedido['apellidos']) ?></td>
            <td><?= number_format($pedido['total'], 2, ',', '.') ?> €</td>
            <td>
                <form method="post" action="pedido_estado.php" class="form-estado">
                    <!-- Qué pedido cambiamos (oculto, como el botón Dar de baja) -->
                    <input type="hidden" name="id_pedido" value="<?= $pedido['id_pedido'] ?>">

                    <select name="estado">
                        <?php foreach ($estados as $estado): ?>
                            <option value="<?= $estado ?>" <?= $estado === $pedido['estado'] ? 'selected' : '' ?>>
                                <?= ucfirst($estado) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit">Cambiar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once 'pie.php'; ?>