<?php
// logout.php cierra la sesión y vuelve a la página de inicio

require_once 'config/conexion.php';   // Aquí está session_start()

$_SESSION = [];

session_destroy();

header('Location: index.php');      // Volvemos a la página de Inicio
exit;
