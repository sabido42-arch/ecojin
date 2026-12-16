<?php
// login.php: formulario de inicio de sesión; comprueba email y contraseña y guarda la sesión

require_once 'config/conexion.php';

// Aquí guardaremos el mensaje de error, si lo hay
$error = '';

// Si se ha enviado el formulario, recogemos email y contraseña
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Buscamos al usuario por su email
    $sql = "SELECT *  FROM usuarios WHERE email = ?";
    $consulta = $pdo->prepare($sql);
    $consulta->execute([$email]);
    $usuario = $consulta->fetch();

    // password_verify compara la contraseña escrita con el hash guardado
    if ($usuario && password_verify($password, $usuario['password'])) {

        // Cambiamos el id de sesión por uno nuevo y borramos el viejo (evita la fijación de sesión)
        session_regenerate_id(true);

        // Guardamos sus datos en la sesión
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['rol'] = $usuario['rol'];

        header('Location: index.php');
        exit;
    } else {         // Si no, preparamos el mensaje de error
        $error = 'Email o contraseña incorrectos.';
    }
}
require_once 'includes/cabecera.php';
?>
<h1>Iniciar sesión</h1>
<?php
if ($error): ?>
    <div class="mensaje error"><?= $error ?></div>
<?php endif; ?>

<!-- Formulario de inicio de sesión -->
<form method="post" action="login.php" class="formulario">

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>

    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" required>


    <label class="ver-password">
        <input type="checkbox" id="verPassword">Mostrar contraseña
    </label>

    <button type="submit">Entrar</button>

</form>
<!-- Si no tienes cuenta, puedes registrarte en este enlace-->
<p class="enlace-cuenta">¿No tienes cuenta?
    <a href="registro.php">Regístrate</a>
</p>

<!-- Script del checkbox "Mostrar contraseña" -->
<script src="assets/js/mostrar_password.js"></script>

<?php require_once 'includes/pie.php'; ?>