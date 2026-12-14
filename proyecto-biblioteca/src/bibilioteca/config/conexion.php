<?php
// Lee una variable de entorno (la define compose.yml). Si falta, avisa con un error
claro
function variableEntorno(string $nombre): string
{
 $valor = getenv($nombre);
 if ($valor === false || $valor === '') {
 throw new RuntimeException("Falta la variable de entorno $nombre");
 }
 return $valor;
}
// Devuelve la conexión a la base de datos. Si no puede conectar, lanza una excepción
function conectar(): PDO
{
 static $pdo = null; // se crea una sola vez y se reutiliza
 if ($pdo === null) {
 $host = variableEntorno('DB_HOST');
 $db = variableEntorno('DB_NAME');
 $user = variableEntorno('DB_USER');
 $pass = variableEntorno('DB_PASS');
 $pdo = new PDO(
 "mysql:host=$host;dbname=$db;charset=utf8mb4",
 $user,
 $pass,
 [
 PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
 PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
 PDO::ATTR_EMULATE_PREPARES => false,
 ]
 );
 }
 return $pdo;
}