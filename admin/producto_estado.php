<?php

/**
 * producto_estado.php
 * Script de acción: da de baja o reactiva un producto
 * (cambia la columna activo) y vuelve al listado
 */

require_once 'guardia.php';

$id = (int) $_POST['id_producto'] ?? 0;

// 1 - 1 = 0 (baja) y 1 - 0 = 1 (reactivar): el mismo botón sirve para las dos cosas.
$sql = "UPDATE productos SET activo = 1 - activo WHERE id_producto = ?";
$consulta = $pdo->prepare($sql);
$consulta->execute([$id]);

header('Location: productos.php');
exit;
