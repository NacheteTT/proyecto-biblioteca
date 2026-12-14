<?php
require __DIR__ . '/includes/funciones.php';
// Valores iniciales del formulario (un libro vacío)
$libro = [
 'titulo' => '',
 'autor' => '',
 'isbn' => '',
 'fecha_publicacion' => '',
 'paginas' => '',
 'precio' => 0,
];
$accion = 'store.php';
$textoBoton = 'Añadir libro';
$titulo = 'Alta de libro';
$claseContenedor = 'contenedor--estrecho';
require __DIR__ . '/includes/header.php';
?>
<a class="enlace-volver" href="index.php">Volver al listado</a>
<?php require __DIR__ . '/includes/formulario_libro.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
Y src/biblioteca/store.php, que recibe los datos y hace el INSERT. No incluye header.php, porque
solo redirige:
<?php
require __DIR__ . '/config/conexion.php';
require __DIR__ . '/includes/funciones.php';
// Lee y valida el formulario (si algo falla, redirige al error y no sigue)
$datos = datosLibroDesdePost();
try {
 $sql = "INSERT INTO libros (titulo, autor, isbn, fecha_publicacion, paginas,
precio)
 VALUES (:titulo, :autor, :isbn, :fecha_publicacion, :paginas, :precio)";
 $sentencia = conectar()->prepare($sql);
 $sentencia->execute($datos);
 redirigir('success.php?ok=store');
} catch (Throwable $error) {
 // El detalle va al log (docker compose logs web); el usuario ve un mensaje 
genérico
 error_log($error->getMessage());
 // 23000 = violación de una restricción (aquí: ISBN repetido)
 if ($error->getCode() === '23000') {
 redirigir('error.php?error=duplicado');
 }
 redirigir('error.php?error=store');
}