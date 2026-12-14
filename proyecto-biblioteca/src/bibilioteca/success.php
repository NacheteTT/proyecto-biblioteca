<?php
require __DIR__ . '/includes/funciones.php';
// Un solo archivo para todos los éxitos: el mensaje depende de ?ok=...
$mensajes = [
 'store' => 'El libro se ha añadido correctamente.',
 'update' => 'El libro se ha modificado correctamente.',
 'destroy' => 'El libro se ha borrado correctamente.',
];
$clave = $_GET['ok'] ?? '';
$mensaje = (is_string($clave) && isset($mensajes[$clave]))
 ? $mensajes[$clave]
 : 'La acción se ha ejecutado correctamente.';
$titulo = 'Operación correcta';
require __DIR__ . '/includes/header.php';
?>
<p class="mensaje mensaje--ok"><?= e($mensaje) ?></p>
<a class="enlace-volver" href="index.php">Volver al listado</a>
<?php require __DIR__ . '/includes/footer.php'; ?>