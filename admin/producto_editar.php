 <?php
    /**
     * producto_editar.php
     * Formulario para editar un producto desde el panel.
     */
    require_once 'guardia.php';

    $id = (int) ($_GET['id'] ?? 0);

    $sql = "SELECT * FROM productos WHERE id_producto = ?";
    $consulta = $pdo->prepare($sql);
    $consulta->execute([$id]);
    $producto = $consulta->fetch();

    if (!$producto) {
        header('Location: productos.php');
        exit;
    }

    $errores = [];       // Aquí se guardan los errores que se produzcan
    $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    // ¿Se ha pulsado el botón "Guardar cambios"?
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        //Leemos cada dato del formulario y quitamos espacios sobrantes
        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);
        $precio = trim($_POST['precio']);
        $precio_oferta = trim($_POST['precio_oferta']);
        $stock = trim($_POST['stock']);
        $id_categoria = $_POST['id_categoria'];
        $imagen = $_FILES['imagen'];

        // Campos vacíos
        if ($nombre === '' || $descripcion === '' || $precio === '' || $stock === '' || $id_categoria === '') {
            $errores[] = 'Todos los campos son obligatorios.';
        }

        // Nombre demasiado largo (en la BD caben 50 caracteres)
        if (mb_strlen($nombre) > 50) {
            $errores[] = 'El nombre no puede tener más de 50 caracteres.';
        }

        // Precio que no sea un número o <= 0
        if (!is_numeric($precio) || $precio <= 0) {
            $errores[] = 'El precio debe ser un número mayor que 0.';
        }

        //Oferta: opcional; si se rellena, tiene que ser más barataq que el precio
        if ($precio_oferta === '') {
            $precio_oferta = null;          //vacío = sin oferta (NULL es la BD)
        } elseif (!is_numeric($precio_oferta) || $precio_oferta <= 0 || $precio_oferta >= $precio) {
            $errores[] = 'La oferta tiene que ser mayor que 0 y menor que el precio.';
        }

        // Stock que no sea un número entero
        if (!ctype_digit($stock)) {
            $errores[] = 'El stock debe ser un número entero (0 o más).';
        }

        $nombre_imagen = $producto['imagen'];

        if ($imagen['error'] !== UPLOAD_ERR_NO_FILE) {
            // Ha elegido una foto: la comprobamos igual que en el alta
            if ($imagen['error'] !== UPLOAD_ERR_OK) {
                $errores[] = 'No se ha podido subir la imagen.';
            } elseif ($imagen['size'] > 2 * 1024 * 1024) {
                $errores[] = 'La imagen no puede pesar más de 2MB.';
            } else {
                $info = getimagesize($imagen['tmp_name']);
                if ($info === false || !isset($tipos[$info['mime']])) {
                    $errores[] = 'La imagen tiene que ser JPG, PNG o WEBP.';
                }
            }
        }

        if (empty($errores)) {

            // Si ha subido una foto nueva: la guardamos y borramos la antigua
            if ($imagen['error'] === UPLOAD_ERR_OK) {
                $nombre_imagen = 'producto_' . uniqid() . '.' . $tipos[$info['mime']];
                move_uploaded_file($imagen['tmp_name'], '../assets/img/productos/' . $nombre_imagen);

                // Borramos el archivo viejo para no llenar la carpeta de fotos que no se usan
                $vieja = '../assets/img/productos/' . $producto['imagen'];
                if ($producto['imagen'] && file_exists($vieja)) {
                    unlink($vieja);
                }
            }

            // Guardamos los cambios SOLO en este producto (WHERE)
            $sql = "UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, precio_oferta = ?, 
            stock = ?, id_categoria = ?, imagen = ? WHERE id_producto = ?";
            $consulta = $pdo->prepare($sql);
            $consulta->execute([$nombre, $descripcion, $precio, $precio_oferta, $stock, $id_categoria, $nombre_imagen, $id]);

            // Guardado: volvemos al listado (así si pulsa F5 no se guarda dos veces)
            header('Location: productos.php');
            exit;
        }
    }

    // Categorías para rellenar el desplegable
    $categorias = $pdo->query("SELECT id_categoria, nombre FROM categorias ORDER BY nombre")->fetchAll();
    require_once 'cabecera.php';
    ?>
 <h1>Editar producto</h1>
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

 <form method="post" action="producto_editar.php?id=<?= $id ?>" class="formulario" enctype="multipart/form-data">

     <label for="nombre">Nombre</label>
     <input type="text" id="nombre" name="nombre" maxlength="50" value="<?= htmlspecialchars($producto['nombre']) ?>" required>

     <label for="descripcion">Descripción</label>
     <textarea id="descripcion" name="descripcion" required><?= htmlspecialchars($producto['descripcion']) ?></textarea>

     <label for="precio">Precio</label>
     <input type="number" step="0.01" min="0.01" id="precio" name="precio" value="<?= htmlspecialchars($producto['precio']) ?>" required>

     <label for="precio_oferta">Precio de oferta</label>
     <input type="number" step="0.01" min="0.01" id="precio_oferta" name="precio_oferta" value="<?= htmlspecialchars($producto['precio_oferta'] ?? '') ?>">
     <samll class="pista">Déjalo vacío si no está en oferta.</samll>

     <label for="stock">Stock</label>
     <input type="number" min="0" id="stock" name="stock" value="<?= htmlspecialchars($producto['stock']) ?>" required>

     <label for="id_categoria">Categoría</label>
     <select id="id_categoria" name="id_categoria" required>
         <option value="">Elige una categoría</option>
         <?php foreach ($categorias as $categoria): ?>
             <option value="<?= $categoria['id_categoria'] ?>" <?= $categoria['id_categoria'] == $producto['id_categoria'] ? 'selected' : '' ?>>
                 <?= htmlspecialchars($categoria['nombre']) ?>
             </option>
         <?php endforeach; ?>
     </select>

     <label for="imagen">Imagen</label>
     <?php if ($producto['imagen']): ?>
         <!-- Foto actual del producto -->
         <img src="../assets/img/productos/<?= htmlspecialchars($producto['imagen']) ?>"
             alt="<?= htmlspecialchars($producto['nombre']) ?>" class="miniatura">
     <?php endif; ?>
     <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp">
     <small class="pista">Déjalo vacío si no quieres cambiar la imagen.</small>

     <button type="submit">Guardar cambios</button>
 </form>

 <?php require_once 'pie.php'; ?>