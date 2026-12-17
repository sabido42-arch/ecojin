<?php

/**
 * guardia.php
 * Protege las páginas del panel de administración.
 * Si no hay sesión iniciada o el usuario no es administrador,
 * lo redirige al login y detiene la ejecución.
 */
require_once '../config/conexion.php';


// Guardia: si no hay sesión o el rol no es admin, lo mandamos al login
if (
    !isset($_SESSION['id_usuario']) ||
    $_SESSION['rol'] !== 'admin'
) {
    header('Location:../login.php');
    exit;
}
