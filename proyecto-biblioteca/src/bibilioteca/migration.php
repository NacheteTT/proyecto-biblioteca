<?php
require __DIR__ . '/config/conexion.php';
try {
 $sql = "CREATE TABLE IF NOT EXISTS libros (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 titulo VARCHAR(150) NOT NULL,
 autor VARCHAR(100) NOT NULL,
 isbn VARCHAR(13) NOT NULL UNIQUE,
 fecha_publicacion DATE NOT NULL,
 paginas INT UNSIGNED NULL,
 precio DECIMAL(8,2) NOT NULL DEFAULT 0
 ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
 conectar()->exec($sql);
 echo 'Migración realizada: la tabla libros existe.';
} catch (Throwable $error) {
 echo 'Error en la migración: ' . htmlspecialchars($error->getMessage());
}