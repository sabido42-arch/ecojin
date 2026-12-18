 <?php
    /**
     * producto_nuevo.php
     * Formulario para dar de alta un producto nuevo desde el panel.
     */
    require_once 'guardia.php';

    // Categorías para rellenar el desplegable
    $categorias = $pdo->query("SELECT id_categoria, 
 nombre FROM categorias ORDER BY nombre")->fetchAll();
    require_once 'cabecera.php';
    ?>
 <h1>Nuevo producto</h1>

 <form method="post" action="producto_nuevo.php" class="formulario">
     <label for="nombre">Nombre</label>
     <input type="text" id="nombre" name="nombre" required>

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