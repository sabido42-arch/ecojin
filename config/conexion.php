<?php
// conexion.php: inicia la sesión y conecta con la base de datos. Lo incluyen todas las páginas

// Inicia la sesión (o recupera la que ya existe) en todas las páginas
session_start();

// Datos de la conexión (los de XAMPP por defecto)
$host = 'localhost';
$bd = 'ecojin';
$usuario = 'root';
$clave = '';

// Conectamos con PDO; si falla, el catch muestra el error y para la página
try {
    $pdo = new PDO("mysql:host=$host;dbname=$bd;charset=utf8mb4", $usuario, $clave);
    // Si una consulta falla, avisa con un error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Las filas llegan como array con el nombre de cada columna  
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
