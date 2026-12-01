<?php

// registro.php: formulario para crear cuenta; valida los datos y guarda la clienta en la BD
require_once 'config/conexion.php';

$errores = []; // aquí guardaremos los errores que encontremos
$exito = false; //pasará a true si el registro sale bien

// ¿Se ha pulsado el botón "Registrarme"?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //Leemos cada dato del formulario y quitamos espacios sobrantes
    $nombre = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    // 1. Campos vacíos
    if ($nombre === '' || $apellidos === '' || $email === '' || $telefono === '') {
        $errores[] = 'Todos los campos son obligatorios.';
    }

    // 2. Email con formato válido
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El email no tiene un formato válido.';
    }

    // 3. Contraseña segura (preg_match busca si hay mayúscula, minúscula, número y símbolo)
    if (strlen($password) < 8) {
        $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errores[] = 'La contraseña debe tener al menos una mayúscula.';
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errores[] = 'La contraseña debe tener al menos una minúscula.';
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errores[] = 'La contraseña debe tener al menos un número.';
    }
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $errores[] = 'La contraseña debe tener al menos un símbolo (!, @, #, ?...).';
    }

    // 4. Las dos contraseñas coinciden
    if ($password !== $password2) {
        $errores[] = 'Las contraseñas no coinciden.';
    }

    // 5. El email no está ya registrado
    if (empty($errores)) {
        $sql = "SELECT id_usuario FROM usuarios WHERE email = ?";
        $consulta = $pdo->prepare($sql);
        $consulta->execute([$email]);
        if ($consulta->fetch()) {
            $errores[] = 'Este email ya está registrado';
        }
    }

    // Si no hay ningún error, guardamos el usuario
    if (empty($errores)) {
        // Convertimos la contraseña en un hash
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // Preparamos el INSERT con huecos (?)
        $sql = "INSERT INTO usuarios (nombre, apellidos, email, password, telefono)
        VALUES (?, ?, ?, ?, ?)";
        $consulta = $pdo->prepare($sql);
        $consulta->execute([$nombre, $apellidos, $email, $hash, $telefono]);
        $exito = true;
    }
}

require_once 'includes/cabecera.php';
?>
<h1>Crear cuenta</h1>
<!-- Si el registro ha ido bien, mensaje de éxito con enlace al login -->
<?php if ($exito): ?>
    <div class="mensaje exito">Su registro se ha completado con éxito.
        <a href="login.php">Iniciar sesión</a>
    </div>
    <!-- Si no, mostramos los errores (si los hay) y el formulario -->
<?php else: ?>
    <?php if (!empty($errores)): ?>
        <div class="mensaje error">
            <p>No se ha podido realizar su registro:</p>
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <!-- Formulario de registro -->
    <form method="post" action="registro.php" class="formulario">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="apellidos">Apellidos</label>
        <input type="text" id="apellidos" name="apellidos" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="telefono">Teléfono</label>
        <input type="tel" id="telefono" name="telefono" required>

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required minlength="8">
        <small class="pista">Mínimo 8 caracteres, con mayúscula, minúscula, número y símbolo.</small>

        <label for="password2">Repetir contraseña</label>
        <input type="password" id="password2" name="password2" required minlength="8">

        <label class="ver-password">
            <input type="checkbox" id="verPassword">Mostrar contraseña
        </label>

        <button type="submit">Registrarme</button>

    </form>
    <!-- Enlace al login para quien ya tiene cuenta -->
    <p class="enlace-cuenta">¿Ya tienes cuenta?
        <a href="login.php">Inicia sesión</a>
    </p>

<?php endif; ?>
<!-- Script del checkbox "Mostrar contraseña" -->
<script src="assets/js/mostrar_password.js"></script>

<?php require_once 'includes/pie.php'; ?>