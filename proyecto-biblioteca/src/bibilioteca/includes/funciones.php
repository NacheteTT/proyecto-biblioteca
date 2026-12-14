<?php
// Escapa un valor para imprimirlo en HTML sin riesgo de XSS
function e(mixed $valor): string
{
 return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}
// Redirige a otra página y detiene el script
function redirigir(string $destino): never
{
 header('Location: ' . $destino);
 exit;
}
// Devuelve el id que llega por $_GET o $_POST. Si no llega o no es un número,
redirige al error
function leerId(array $origen): string
{
 if (!isset($origen['id']) || !is_string($origen['id']) ||
!ctype_digit($origen['id'])) {
 redirigir('error.php?error=id');
 }
 return $origen['id'];
}
// Busca un libro por id. Si no existe o falla la base de datos, redirige al error
function buscarLibro(string $id): array
{
 try {
 $sentencia = conectar()->prepare('SELECT * FROM libros WHERE id = :id');
 $sentencia->execute(['id' => $id]);
 $libro = $sentencia->fetch(); // false si no hay ninguna fila
 } catch (Throwable $error) {
 error_log($error->getMessage());
 redirigir('error.php?error=bd');
 }
 if (!$libro) {
 redirigir('error.php?error=libro');
 }
 return $libro;
}
// Lee y valida en el servidor los datos del formulario de libros (POST).
// Devuelve un array listo para usar como parámetros de la consulta.
function datosLibroDesdePost(): array
{
 $campos = ['titulo', 'autor', 'isbn', 'fecha_publicacion', 'paginas', 'precio'];
 foreach ($campos as $campo) {
 if (!isset($_POST[$campo]) || !is_string($_POST[$campo])) {
 redirigir('error.php?error=datos');
 }
 }
 $titulo = trim($_POST['titulo']);
 $autor = trim($_POST['autor']);
 $isbn = trim($_POST['isbn']);
 $fecha_publicacion = trim($_POST['fecha_publicacion']);
 $paginas = trim($_POST['paginas']);
 $precio = trim($_POST['precio']);
 if ($precio === '') {
 $precio = '0';
 }
 $fecha = DateTime::createFromFormat('Y-m-d', $fecha_publicacion);
 if (
 $titulo === '' ||
 $autor === '' ||
 !preg_match('/^[0-9]{13}$/', $isbn) ||
 !$fecha || $fecha->format('Y-m-d') !== $fecha_publicacion ||
 ($paginas !== '' && !ctype_digit($paginas)) ||
 !is_numeric($precio) || $precio < 0
 ) {
 redirigir('error.php?error=datos');
 }
 return [
 'titulo' => $titulo,
 'autor' => $autor,
 'isbn' => $isbn,
 'fecha_publicacion' => $fecha_publicacion,
 'paginas' => ($paginas === '') ? null : (int)$paginas,
 'precio' => $precio,
 ];
}