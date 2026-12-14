<?php
// Espera que la página defina antes $titulo y, opcionalmente, $claseContenedor
$titulo = $titulo ?? 'Biblioteca';
$claseContenedor = $claseContenedor ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title><?= e($titulo) ?></title>
 <link rel="stylesheet" href="css/style.css">
</head>
<body>
 <div class="contenedor <?= e($claseContenedor) ?>">
 <h1><?= e($titulo) ?></h1>