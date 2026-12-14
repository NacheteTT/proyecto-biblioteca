<?php
require __DIR__ . '/config/conexion.php';
require __DIR__ . '/includes/funciones.php';
try {
 $sentencia = conectar()->prepare('SELECT id, titulo, autor FROM libros ORDER BY
id');
 $sentencia->execute();
} catch (Throwable $error) {
 error_log($error->getMessage());
 redirigir('error.php?error=bd');
}
$titulo = 'Biblioteca';
require __DIR__ . '/includes/header.php';
?>
<a class="btn" href="create.php">Añadir libro</a>
<table>
 <tr>
 <th>#</th>
 <th>Libro</th>
 <th>Operación</th>
 </tr>
 <?php while ($fila = $sentencia->fetch()): ?>
 <tr>
 <td><?= (int)$fila['id'] ?></td>
 <td><?= e($fila['titulo'] . ' (' . $fila['autor'] . ')') ?></td>
 <td>
 <a class="btn" href="show.php?id=<?= (int)$fila['id'] ?>">Ver</a>
 <a class="btn" href="edit.php?id=<?= (int)$fila['id'] ?>">Editar</a>
 <a class="btn btn--peligro" href="delete.php?id=<?= (int)$fila['id']
?>">Borrar</a>
 </td>
 </tr>
 <?php endwhile; ?>
</table>
<?php require __DIR__ . '/includes/footer.php'; ?>