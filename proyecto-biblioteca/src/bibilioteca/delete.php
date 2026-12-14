<?php
require __DIR__ . '/config/conexion.php';
require __DIR__ . '/includes/funciones.php';
$libro = buscarLibro(leerId($_GET));
$titulo = 'Confirmación de borrado';
$claseContenedor = 'contenedor--estrecho';
require __DIR__ . '/includes/header.php';
?>
<a class="enlace-volver" href="index.php">Cancelar y volver</a>
<p>¿Seguro que quieres borrar este libro?</p>
<table>
 <tr><th>#</th> <td><?= (int)$libro['id'] ?></td></tr>
 <tr><th>Título</th> <td><?= e($libro['titulo']) ?></td></tr>
 <tr><th>Autor</th> <td><?= e($libro['autor']) ?></td></tr>
 <tr><th>ISBN</th> <td><?= e($libro['isbn']) ?></td></tr>
</table>
<!-- El borrado se hace por POST, nunca por un enlace (GET) -->
<form action="destroy.php" method="post">
 <input type="hidden" name="id" value="<?= (int)$libro['id'] ?>">
 <button class="btn btn--peligro btn--ancho" type="submit">Borrar libro</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>