<?php
// Formulario común de alta y edición.
// Espera: $libro (array con los valores), $accion (archivo de destino) y $textoBoton
?>
<form action="<?= e($accion) ?>" method="post">
 <?php if (isset($libro['id'])): ?>
 <!-- El id viaja oculto: sin él update.php no sabría qué libro modificar -->
 <input type="hidden" name="id" value="<?= (int)$libro['id'] ?>">
 <?php endif; ?>
 <label for="titulo">Título:</label>
 <input type="text" name="titulo" id="titulo"
 value="<?= e($libro['titulo']) ?>"
 placeholder="Ej.: Cien años de soledad"
 required maxlength="150">
 <label for="autor">Autor:</label>
 <input type="text" name="autor" id="autor"
 value="<?= e($libro['autor']) ?>"
 placeholder="Ej.: Gabriel García Márquez"
 required maxlength="100">
 <label for="isbn">ISBN (13 dígitos):</label>
 <input type="text" name="isbn" id="isbn"
 value="<?= e($libro['isbn']) ?>"
 placeholder="Ej.: 9780000000011"
 required pattern="[0-9]{13}" maxlength="13">
 <label for="fecha_publicacion">Fecha de publicación:</label>
 <input type="date" name="fecha_publicacion" id="fecha_publicacion"
 value="<?= e($libro['fecha_publicacion']) ?>"
 required>
 <label for="paginas">Páginas (opcional):</label>
 <input type="number" name="paginas" id="paginas" min="1" step="1"
 value="<?= e($libro['paginas']) ?>">
 <label for="precio">Precio (€):</label>
 <input type="number" name="precio" id="precio" min="0" step="0.01"
 value="<?= e($libro['precio']) ?>">
 <button class="btn btn--ancho" type="submit"><?= e($textoBoton) ?></button>
</form>