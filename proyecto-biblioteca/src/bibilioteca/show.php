<?php
require __DIR__ . '/config/conexion.php';
require __DIR__ . '/includes/funciones.php';
$libro = buscarLibro(leerId($_GET));
$titulo = 'Ficha del libro';
require __DIR__ . '/includes/header.php';
?>
<a class="enlace-volver" href="index.php">Volver al listado</a>
<table>
 <tr><th>#</th> <td><?= (int)$libro['id'] ?></td></tr>
 <tr><th>Título</th> <td><?= e($libro['titulo']) ?></td></tr>
 <tr><th>Autor</th> <td><?= e($libro['autor']) ?></td></tr>
 <tr><th>ISBN</th> <td><?= e($libro['isbn']) ?></td></tr>
 <tr><th>Fecha de publicación</th> <td><?= e($libro['fecha_publicacion'])
?></td></tr>
 <tr><th>Páginas</th> <td><?= e($libro['paginas'] ?? 'No consta')
?></td></tr>
 <tr><th>Precio</th> <td><?= e($libro['precio']) ?> €</td></tr>
</table>
<a class="btn" href="edit.php?id=<?= (int)$libro['id'] ?>">Editar</a>
<a class="btn btn--peligro" href="delete.php?id=<?= (int)$libro['id'] ?>">Borrar</a>
<?php require __DIR__ . '/includes/footer.php'; ?>