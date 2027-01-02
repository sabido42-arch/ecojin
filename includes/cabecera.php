<!DOCTYPE html>
<!-- cabecera.php: cabecera y menú comunes a todas las páginas-->
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mary Carmen · Limpieza ecológica</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>

<body>
    <header class="cabecera">
        <a href="index.php" class="logo">
            <img src="assets/img/logo.svg" alt="Mary Carmen - Limpieza ecológica">
        </a>

        <!-- Menú: Inicio, Productos, carrito con contador y zona de usuario -->
        <nav class="menu">
            <a href="index.php">Inicio</a>
            <a href="catalogo.php">Productos</a>
            <a href="ofertas.php">Ofertas</a>
            <!-- Buscador: va por GET porque solo consulta, no cambia nada -->
            <form method="get" action="buscar.php" class="buscador">
                <input type="search" name="q" placeholder="Buscar productos..." required>
                <button type="submit">🔍</button>
            </form>
            <a href="carrito.php"><span class="icono-carrito">🛒
                    <span class="contador"><?= array_sum($_SESSION['carrito'] ?? []) ?></span></span></a>
            <?php

            // Si la sesión de un usuario está activa sale un punto verde en el icono del usuario
            if (isset($_SESSION['id_usuario'])): ?>
                <span class="usuario">
                    <span class="icono-usuario">👤
                        <span class="punto-verde"></span></span>
                    <!-- Nombre de la usuaria conectada -->
                    <?= htmlspecialchars($_SESSION['nombre']) ?>
                    <?php

                    // Si el usuario que está en sesión es la administradora, verá el Panel
                    if ($_SESSION['rol'] === 'admin'): ?>
                        <a href="admin/index.php">Panel</a>
                    <?php endif; ?>
                    <a href="logout.php">Cerrar sesión</a>
                    <a href="mis_pedidos.php">Mis pedidos</a>
                    <a href="mis_favoritos.php">Mis favoritos</a>
                </span>
            <?php else: ?>
                <a href="login.php">Iniciar sesión</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>