<?php

// hacer_pedido.php: guarda el pedido en la BD (pedidos y lineas_pedido) y muestra la confirmación
require_once 'config/conexion.php';

// Guardia: si no ha iniciado sesión, la mandamos al login
if (!isset($_SESSION['id_usuario'])) {
  header('Location: login.php');
  exit;
}
// Cogemos la cesta de la sesión (o vacía) y preparamos las líneas y el total
$carrito = $_SESSION['carrito'] ?? [];
$lineas = [];
$total = 0;

// Recalculamos con los precios de la BD (no nos fiamos de lo que llega del navegador)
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
// Si no hay ningún producto, nos lleva al carrito (no se guarda un pedido vacío)
if (empty($lineas)) {
  header('Location: carrito.php');
  exit;
}
// Insertamos el pedido en la BD (el id, la fecha y el estado los rellena MySQL solo)
$sql = "INSERT INTO pedidos (id_usuario, total)
        VALUES (?, ?)";
$consulta = $pdo->prepare($sql);
$consulta->execute([$_SESSION['id_usuario'], $total]);
// lastInsertId(): número del pedido que acaba de crear MySQL; lo necesitamos para guardar sus líneas
$id_pedido = $pdo->lastInsertId();
// Guardamos cada producto del pedido con el precio de hoy, por si mañana cambia
foreach ($lineas as $linea) {
  $sql = "INSERT INTO lineas_pedido(id_producto, cantidad, 
    precio, id_pedido)
    VALUES(?,?,?,?)";
  $consulta = $pdo->prepare($sql);
  $consulta->execute([
    $linea['id_producto'],
    $linea['cantidad'],
    $linea['precio'],
    $id_pedido
  ]);
}
// Vaciamos el carrito de la sesión
unset($_SESSION['carrito']);

require_once 'includes/cabecera.php';
?>
<!-- Mensaje de confirmación con el número de pedido -->
<div class="pedido-ok">
  <h1>Pedido realizado</h1>
  <p>Tu número de pedido es: <?= $id_pedido ?></p>
  <p>Puedes recoger tu pedido en la tienda</p>

  <p><a href="catalogo.php" class="boton">Seguir comprando</a></p>
</div>

<?php
require_once 'includes/pie.php';
?>