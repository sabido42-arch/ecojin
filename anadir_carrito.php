<?php

// añadir_carrito.php: añade los productos seleccionados al carrito
require_once 'config/conexion.php';

// id del producto que ha pulsado la clienta,viene del campo oculto del formulario
// (int) lo convierte en número
$id = (int) $_POST['id_producto'];

// Si no existe carrito en la sesión se crea uno vacío 
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Si este producto ya está en el carrito 
if (isset($_SESSION['carrito'][$id])) {
    $_SESSION['carrito'][$id]++;        // Cuantas unidades lleva, le sumamos 1 a su cantidad
} else {
    $_SESSION['carrito'][$id] = 1;      // Si no estaba, lo añadimos con cantidad 1
}

// Volver a la página de la que venimos si no lo sabe, al catálogo
$volver = $_SERVER['HTTP_REFERER'] ?? 'catalogo.php';
header('Location: ' . $volver);
exit;
