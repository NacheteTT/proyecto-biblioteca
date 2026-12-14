<?php
require __DIR__ . '/includes/funciones.php';
// Un solo archivo para todos los errores: el mensaje depende de ?error=...
$mensajes = [
 'id' => 'No ha llegado el id del libro o no es válido.',
 'libro' => 'No existe ningún libro con ese id.',
 'datos' => 'Datos incompletos o incorrectos.',
 'duplicado' => 'Ya existe un libro con ese ISBN.',
 'store' => 'No se ha podido guardar el libro.',
 'update' => 'No se ha podido modificar el libro.',
 'destroy' => 'No se ha podido borrar el libro.',
 'bd' => 'Error al acceder a la base de datos.',
];
$clave = $_GET['error'] ?? '';
$mensaje = (is_string($clave) && isset($mensajes[$clave]))
 ? $mensajes[$clave]
 : 'La acción NO se ha ejecutado correctamente.';
$titulo = 'Se ha producido un error';
require __DIR__ . '/includes/header.php';
?>
<p class="mensaje mensaje--error"><?= e($mensaje) ?></p>
<a class="enlace-volver" href="index.php">Volver al listado</a>
<?php require __DIR__ . '/includes/footer.php'; ?>