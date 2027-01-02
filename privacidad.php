<?php

/**
 * privacidad.php
 * Política de privacidad y de cookies de la tienda.
 */

require_once 'config/conexion.php';
require_once 'includes/cabecera.php';
?>

<div class="texto-legal">
    <h1>Política de privacidad y cookies</h1>

    <h2>Quién es la responsable</h2>
    <p>Mary Carmen · Productos de limpieza ecológicos · C/ Sol, 19 · mary@ecojin.com (datos de ejemplo)</p>

    <h2>Qué datos guardamos</h2>
    <p>Cuando creas una cuenta: nombre, apellidos, email, teléfono (opcional) y tu contraseña cifrada.
        Cuando compras: tus pedidos. Si marcas favoritos: los productos que has guardado.</p>

    <h2>Para qué los usamos</h2>
    <p>Solo para gestionar tu cuenta, preparar tus pedidos para recoger en el local y guardar tus favoritos.
        No los vendemos ni los cedemos a nadie.</p>

    <h2>Cuánto tiempo los guardamos</h2>
    <p>Mientras tengas tu cuenta. Los pedidos se conservan el tiempo que obliga la ley.</p>

    <h2>Tus derechos</h2>
    <p>Puedes pedir ver, corregir o borrar tus datos, o limitar su uso, escribiendo a mary@ecojin.com (datos de ejemplo).
        Si crees que no los tratamos bien, puedes reclamar ante la Agencia Española de Protección de Datos (aepd.es).</p>

    <h2>Cookies</h2>
    <p>Solo usamos una cookie técnica, <strong>PHPSESSID</strong>, que mantiene tu sesión y tu carrito
        mientras navegas. Se borra al cerrar sesión o el navegador. No usamos cookies de publicidad ni de análisis.</p>
    <p>Cuando pulsas "Entendido" en el aviso, tu navegador guarda <strong>cookies_aceptadas</strong>
        (en el almacenamiento local) para no volver a mostrártelo.</p>
</div>

<?php require_once 'includes/pie.php'; ?>