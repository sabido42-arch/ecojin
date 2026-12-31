<?php

/**
 * buscar.php
 * Muestra los productos cuyo nombre contiene lo que se ha buscado
 */

require_once 'config/conexion.php';

// Lo que ha escrito el cliente en el buscador
$busqueda = trim($_GET['q'] ?? '');

// LIKE busca la palabra DENTRO del nombre:%="cualquier cosa delante o detrás".
$sql = "SELECT id_producto, nombre, precio, precio_oferta, imagen FROM productos 
    WHERE nombre LIKE ? AND activo = 1 ORDER BY nombre";
$consulta = $pdo->prepare($sql);
$consulta->execute(['%' . $busqueda . '%']);
$productos = $consulta->fetchAll();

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

<h1>Resultados para "<?= htmlspecialchars($busqueda) ?>"</h1>
<!-- Si no hay ningún producto, mostramos un aviso -->
<?php if (empty($productos)): ?>
    <p class="sin-productos">No hemos encontrado productos con esa búsqueda.</p>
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