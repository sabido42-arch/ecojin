<?php
// index.php: panel de administración (solo puede entrar la administradora)
require_once '../config/conexion.php';
// ../ porque este archivo está dentro de la carpeta admin

// Guardia: si no hay sesión o el rol no es admin, lo mandamos al login
if (
    !isset($_SESSION['id_usuario']) ||
    $_SESSION['rol'] !== 'admin'
) {
    header('Location:../login.php');
    exit;
}
?>

<!DOCTYPE html>
<!-- Sesión iniciada por la administradora, nos lleva al panel de administración-->
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de administración · Mary Carmen</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>

<body>
    <header class="cabecera">
        <a href="../index.php" class="logo">
            <img src="../assets/img/logo.svg" alt="Mary Carmen - Limpieza ecológica">
        </a>

        <!-- Menú propio del panel -->
        <nav class="menu">
            <a href="../index.php">Ver la tienda</a>
            <a href="../logout.php">Cerrar sesión</a>
        </nav>
    </header>
    <main>
        <h1>Panel de administración</h1>
        <p>Hola, <?= htmlspecialchars($_SESSION['nombre']) ?>.
            Desde aquí podrás gestionar los productos, los pedidos y las ofertas de la tienda.</p>
        <p><em>(Las opciones del panel se programarán en el Incremento 2.)</em></p>
    </main>
</body>

</html>