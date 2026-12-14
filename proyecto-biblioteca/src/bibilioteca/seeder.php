<?php
require __DIR__ . '/config/conexion.php';
// Datos de prueba (los ISBN son ficticios)
$libros = [
 ['titulo' => 'Cien años de soledad', 'autor' => 'Gabriel García Márquez',
'isbn' => '9780000000011', 'fecha_publicacion' => '1967-05-30', 'paginas' => 471,
'precio' => 19.90],
 ['titulo' => '1984', 'autor' => 'George Orwell',
'isbn' => '9780000000028', 'fecha_publicacion' => '1949-06-08', 'paginas' => 352,
'precio' => 12.50],
 ['titulo' => 'El Quijote', 'autor' => 'Miguel de Cervantes',
'isbn' => '9780000000035', 'fecha_publicacion' => '1605-01-16', 'paginas' => 1200,
'precio' => 24.00],
 ['titulo' => 'La sombra del viento', 'autor' => 'Carlos Ruiz Zafón',
'isbn' => '9780000000042', 'fecha_publicacion' => '2001-04-06', 'paginas' => 576,
'precio' => 16.95],
 ['titulo' => 'Rimas y leyendas', 'autor' => 'Gustavo Adolfo Bécquer',
'isbn' => '9780000000059', 'fecha_publicacion' => '1871-01-01', 'paginas' => null,
'precio' => 8.00],
 ['titulo' => 'Platero y yo', 'autor' => 'Juan Ramón Jiménez',
'isbn' => '9780000000066', 'fecha_publicacion' => '1914-01-01', 'paginas' => 160,
'precio' => 9.50],
 ['titulo' => 'Fahrenheit 451', 'autor' => 'Ray Bradbury',
'isbn' => '9780000000073', 'fecha_publicacion' => '1953-10-19', 'paginas' => 208,
'precio' => 11.00],
 ['titulo' => 'Ensayo sobre la ceguera', 'autor' => 'José Saramago',
'isbn' => '9780000000080', 'fecha_publicacion' => '1995-01-01', 'paginas' => 400,
'precio' => 15.75],
];
try {
 $pdo = conectar();
 // Para poder ejecutar el seeder varias veces sin duplicar datos
 $total = $pdo->query('SELECT COUNT(*) FROM libros')->fetchColumn();
 if ($total > 0) {
 echo "La tabla ya tiene $total libros. No se inserta nada.";
 exit;
 }
 $sql = "INSERT INTO libros (titulo, autor, isbn, fecha_publicacion, paginas,
precio)
 VALUES (:titulo, :autor, :isbn, :fecha_publicacion, :paginas, :precio)";
 // Se prepara una vez y se ejecuta una vez por libro
 $sentencia = $pdo->prepare($sql);
 // Transacción: o se insertan todos o ninguno
 $pdo->beginTransaction();
 foreach ($libros as $libro) {
 $sentencia->execute($libro);
 }
 $pdo->commit();
 echo count($libros) . ' libros insertados correctamente.';
} catch (Throwable $error) {
 if (isset($pdo) && $pdo->inTransaction()) {
 $pdo->rollBack();
 }
 echo 'Error en el seeder: ' . htmlspecialchars($error->getMessage());
}