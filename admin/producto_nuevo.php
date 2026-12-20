 <?php
    /**
     * producto_nuevo.php
     * Formulario para dar de alta un producto nuevo desde el panel.
     */
    require_once 'guardia.php';

    $errores = [];       // Aquí se guardan los errores que se produzcan

    // ¿Se ha pulsado el botón "Guardar producto"?
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        //Leemos cada dato del formulario y quitamos espacios sobrantes
        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);
        $precio = trim($_POST['precio']);
        $stock = trim($_POST['stock']);
        $id_categoria = $_POST['id_categoria'];

        // 1. Campos vacíos
        if ($nombre === '' || $descripcion === '' || $precio === '' || $stock === '' || $id_categoria === '') {
            $errores[] = 'Todos los campos son obligatorios.';
        }

        // Nombre demasiado largo (en la BD caben 50 caracteres)
        if (mb_strlen($nombre) > 50) {
            $errores[] = 'El nombre no puede tener más de 50 catacteres.';
        }

        // 2. Precio que no sea un número o <= 0
        if (!is_numeric($precio) || $precio <= 0) {
            $errores[] = 'El precio debe ser un número mayor que 0.';
        }

        // 3. Stock que no sea un número entero
        if (!ctype_digit($stock)) {
            $errores[] = 'El stock debe ser un número entero (0 o más).';
        }
        if (empty($errores)) {
            // Preparamos el INSERT con huecos (?)
            $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, id_categoria)
        VALUES (?, ?, ?, ?, ?)";
            $consulta = $pdo->prepare($sql);
            $consulta->execute([$nombre, $descripcion, $precio, $stock, $id_categoria]);

            // Guardado: volvemos al listado (así si pulsa F5 no se guarda dos veces)
            header('Location: productos.php');
            exit;
        }
    }

    // Categorías para rellenar el desplegable
    $categorias = $pdo->query("SELECT id_categoria, 
 nombre FROM categorias ORDER BY nombre")->fetchAll();
    require_once 'cabecera.php';
    ?>
 <h1>Nuevo producto</h1>
 <!-- Si hay errores, los mostramos en una lista -->
 <?php if (!empty($errores)): ?>
     <div class="mensaje error">
         <p>No se ha podido guardar el producto:</p>
         <ul>
             <?php foreach ($errores as $error): ?>
                 <li><?= $error ?></li>
             <?php endforeach; ?>
         </ul>
     </div>
 <?php endif; ?>

 <form method="post" action="producto_nuevo.php" class="formulario">

     <label for="nombre">Nombre</label>
     <input type="text" id="nombre" name="nombre" maxlength="50" required>

     <label for="descripcion">Descripción</label>
     <textarea id="descripcion" name="descripcion" required></textarea>

     <label for="precio">Precio</label>
     <input type="number" step="0.01" min="0.01" id="precio" name="precio" required>

     <label for="stock">Stock</label>
     <input type="number" min="0" id="stock" name="stock" required>

     <label for="id_categoria">Categoría</label>
     <select id="id_categoria" name="id_categoria" required>
         <option value="">Elige una categoría</option>
         <?php foreach ($categorias as $categoria): ?>
             <option value="<?= $categoria['id_categoria'] ?>"><?= htmlspecialchars($categoria['nombre']) ?></option>
         <?php endforeach; ?>
     </select>
     <button type="submit">Guardar producto</button>
 </form>

 <?php require_once 'pie.php'; ?>