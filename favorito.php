<?php

/**
 * favorito.php
 * Añade o quita un producto de los favoritos de la clienta
 */

require_once 'config/conexion.php';

// Guardia: si no ha iniciado sesión, la mandamos al login
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}


$id_usuario = $_SESSION['id_usuario'];
$id_producto = (int) ($_POST['id_producto'] ?? 0);

// ¿Esta clienta ya tiene este producto en favorito?
$sql = "SELECT id_favorito FROM favoritos WHERE id_usuario = ? 
AND id_producto = ?";
$consulta = $pdo->prepare($sql);
$consulta->execute([$id_usuario, $id_producto]);

if ($consulta->fetch()) {
    // Ya estaba: pulsar otra vez el corazón lo quita
    $sql = "DELETE FROM favoritos WHERE id_usuario = ? AND id_producto = ?";
} else {
    // No estaba: lo añadimos
    $sql = "INSERT INTO favoritos (id_usuario, id_producto) VALUES (?, ?)";
}
$consulta = $pdo->prepare($sql);
$consulta->execute([$id_usuario, $id_producto]);

// Volver a la página de la que venimos (si no lo sabe, al catálogo)
$volver = $_SERVER['HTTP_REFERER'] ?? 'catalogo.php';
header('Location: ' . $volver);
exit;
