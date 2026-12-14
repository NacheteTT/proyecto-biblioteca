<?php
require __DIR__ . '/config/conexion.php';
require __DIR__ . '/includes/funciones.php';
$id = leerId($_POST);
try {
 $sentencia = conectar()->prepare('DELETE FROM libros WHERE id = :id');
 $sentencia->execute(['id' => $id]);
 // rowCount() = filas borradas. Si es 0, ese id no existía
 if ($sentencia->rowCount() === 0) {
 redirigir('error.php?error=libro');
 }
 redirigir('success.php?ok=destroy');
} catch (Throwable $error) {
 error_log($error->getMessage());
 redirigir('error.php?error=destroy');
}