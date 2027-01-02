<?php

/**
 * mis_favoritos.php
 * Muestra los productos favoritos de la clienta.
 */

require_once 'config/conexion.php';

// Guardia: si no ha iniciado sesión, la mandamos al login
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

// Productos favoritos de esta clienta: JOIN para sacar nombre, precio e imagen de productos
$sql = "SELECT productos.id_producto, productos.nombre, productos.precio,
               productos.precio_oferta, productos.imagen
        FROM favoritos
        JOIN productos ON favoritos.id_producto = productos.id_producto
        WHERE favoritos.id_usuario = ? AND productos.activo = 1
        ORDER BY productos.nombre";
$consulta = $pdo->prepare($sql);
$consulta->execute([$_SESSION['id_usuario']]);
$productos = $consulta->fetchAll();

// Ids de los productos que esta clienta tiene en favoritos (vacío si no hay sesión)
$mis_favoritos = [];
$sql = "SELECT id_producto FROM favoritos WHERE id_usuario = ?";
$consulta = $pdo->prepare($sql);
$consulta->execute([$_SESSION['id_usuario']]);
$mis_favoritos = $consulta->fetchAll(PDO::FETCH_COLUMN);

require_once 'includes/cabecera.php';
?>

<h1>Mis favoritos</h1>
<!-- Si no hay ningún producto en favoritos, mostramos un aviso -->
<?php if (empty($productos)): ?>
    <p class="sin-productos">Todavía no tienes productos favoritos.
        Pulsa el 🤍 de un producto para guardarlo.</p>
<?php endif; ?>
<!--Forma en la que se verán los productos-->
<div class="catalogo">
    <?php
    foreach ($productos as $producto): ?>
        <div class="tarjeta">
            <?php if ($producto['precio_oferta'] !== null): ?>
                <!-- Letrero en la esquina si el producto está en oferta -->
                <span class="etiqueta-oferta">Oferta</span>
            <?php endif; ?>
            <!-- Corazón de favoritos: lleno si ya es favorito, vacío si no -->
            <form method="post" action="favorito.php" class="form-favorito">
                <input type="hidden" name="id_producto" value="<?= $producto['id_producto'] ?>">
                <button type="submit" title="Favoritos">
                    <?= in_array($producto['id_producto'], $mis_favoritos) ? '❤️' : '🤍' ?>
                </button>
            </form>
            <img src="assets/img/productos/<?= htmlspecialchars($producto['imagen']) ?>"
                alt="<?= htmlspecialchars($producto['nombre']) ?>">
            <h3><?= htmlspecialchars($producto['nombre']) ?></h3>
            <?php if ($producto['precio_oferta'] !== null): ?>
                <p class="precio">
                    <del><?= number_format($producto['precio'], 2, ',', '.') ?> €</del>
                    <?= number_format($producto['precio_oferta'], 2, ',', '.') ?> €
                </p>
            <?php else: ?>
                <p class="precio"><?= number_format($producto['precio'], 2, ',', '.') ?> €</p>
            <?php endif; ?>
            <!-- Botón Añadir: envía el id del producto en un campo oculto -->
            <form method="post" action="anadir_carrito.php" class="form-carrito">
                <input type="hidden" name="id_producto" value="<?= $producto['id_producto'] ?>">
                <button type="submit">Añadir al carrito</button>
            </form>

        </div>
    <?php endforeach; ?>
</div>

<?php
require_once 'includes/pie.php';
?>