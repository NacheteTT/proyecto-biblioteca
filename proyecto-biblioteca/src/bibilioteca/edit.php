<?php
require __DIR__ . '/config/conexion.php';
require __DIR__ . '/includes/funciones.php';
// El formulario se rellena con los datos del libro
$libro = buscarLibro(leerId($_GET));
$accion = 'update.php';
$textoBoton = 'Guardar cambios';
$titulo = 'Edición de libro';
$claseContenedor = 'contenedor--estrecho';
require __DIR__ . '/includes/header.php';
?>
<a class="enlace-volver" href="index.php">Volver al listado</a>
<?php require __DIR__ . '/includes/formulario_libro.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>