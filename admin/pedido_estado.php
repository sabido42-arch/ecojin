<?php

/**
 * pedido_estado.php
 * Cambia el estado de un pedido
 */

require_once 'guardia.php';

// Número de pedido del input oculto
$id = (int) ($_POST['id_pedido'] ?? 0);
// estado elegido en el desplegable
$estado = trim($_POST['estado'] ?? '');

$estados = ['pendiente', 'preparado', 'entregado', 'cancelado'];
if (!in_array($estado, $estados)) {
    header('Location: pedidos.php');
    exit;
}

$sql = "UPDATE pedidos SET estado = ? WHERE id_pedido = ?";
$consulta = $pdo->prepare($sql);
$consulta->execute([$estado, $id]);

header('Location: pedidos.php');
exit;
