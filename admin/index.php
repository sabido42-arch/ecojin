<?php
require_once 'guardia.php';
require_once 'cabecera.php';
?>
<h1>Panel de administración</h1>
<p>Hola, <?= htmlspecialchars($_SESSION['nombre']) ?>.
    Desde aquí podrás gestionar los productos, los pedidos y las ofertas de la tienda.</p>
<?php
require_once 'pie.php';
?>