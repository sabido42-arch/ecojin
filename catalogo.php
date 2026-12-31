<?php

// catalogo.php: página donde podemos ver y comprar todos los productos
require_once 'config/conexion.php';

if (isset($_GET['categoria'])) {

    // Han pulsado una categoría: solo los productos de esa categoría
    $sql = "SELECT id_producto, nombre, precio, precio_oferta, imagen FROM 
productos WHERE id_categoria = ? AND activo = 1 ORDER BY nombre";
    $consulta = $pdo->prepare($sql);
    $consulta->execute([$_GET['categoria']]);
} else {

    // No han pulsado ninguna (o han pulsado "Todas"): todos los productos
    $sql = "SELECT id_producto, nombre, precio, precio_oferta, imagen FROM productos 
    WHERE activo = 1 ORDER BY nombre";
    $consulta = $pdo->prepare($sql);
    $consulta->execute();
}
$productos = $consulta->fetchAll();

// Categorías para los botones del filtro
$sqlCategorias = "SELECT id_categoria, nombre FROM categorias ORDER BY nombre";
$consultaCategorias = $pdo->prepare($sqlCategorias);
$consultaCategorias->execute();
$categorias = $consultaCategorias->fetchAll();

// Ids de los productos que esta clienta tiene en favoritos (vacío si no hay sesión)
$mis_favoritos = [];
if (isset($_SESSION['id_usuario'])) {
    $sql = "SELECT id_producto FROM favoritos WHERE id_usuario = ?";
    $consulta = $pdo->prepare($sql);
    $consulta->execute([$_SESSION['id_usuario']]);
    $mis_favoritos = $consulta->fetchAll(PDO::FETCH_COLUMN);
}

require_once 'includes/cabecera.php';
?>

<h1>Nuestros productos</h1>
<!-- Botones del filtro por categoría (la elegida lleva la clase "activa") -->
<div class="filtro-categorias">
    <a href="catalogo.php" class="<?= !isset($_GET['categoria']) ? 'activa' : '' ?>">Todas</a>
    <?php foreach ($categorias as $categoria): ?>
        <a href="catalogo.php?categoria=<?= $categoria['id_categoria'] ?>"
            class="<?= (isset($_GET['categoria']) && $_GET['categoria'] == $categoria['id_categoria']) ? 'activa' : '' ?>">
            <?= htmlspecialchars($categoria['nombre']) ?>
        </a>
    <?php endforeach; ?>
</div>
<!-- Si la categoría no tiene productos, mostramos un aviso -->
<?php if (empty($productos)): ?>
    <p class="sin-productos">Todavía no hay productos en esta categoría.</p>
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