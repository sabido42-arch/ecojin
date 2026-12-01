<?php

// actualizar_carrito.php: suma, resta o quita un producto del carrito
require_once 'config/conexion.php';

// Solo si llega desde los botones del carrito (POST): id del producto y acción pulsada
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id_producto'];
    $accion = $_POST['accion'];

    // Si ese producto está en el carrito
    if (isset($_SESSION['carrito'][$id])) {

        // Botón +: sumamos un producto
        if ($accion === 'sumar') {
            $_SESSION['carrito'][$id]++;

            // Botón -: restamos un producto
        } elseif ($accion === 'restar') {
            $_SESSION['carrito'][$id]--;

            // Si la cantidad llega a 0, quitamos el producto del carrito       
            if ($_SESSION['carrito'][$id] <= 0) {
                unset($_SESSION['carrito'][$id]);
            }

            // Papelera: quitamos el producto del carrito
        } elseif ($accion === 'quitar') {
            unset($_SESSION['carrito'][$id]);
        }
    }
}

// Nos lleva al carrito
header('Location: carrito.php');
exit;
