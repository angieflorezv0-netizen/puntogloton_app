<?php
$logged = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Punto Glotón</title>
<link rel="stylesheet" href="/puntogloton/public/css/style.css">
</head>
<body>
<div class="navbar">
  <div class="logo">Punto Glotón</div>
  <div class="menu">
    <?php if($logged): ?>
      <a href="/puntogloton/index.php?route=dashboard">Dashboard</a>
      <a href="/puntogloton/index.php?route=productos/index">Productos</a>
      <a href="/puntogloton/index.php?route=clientes/index">Clientes</a>
      <a href="/puntogloton/index.php?route=ventas/index">Ventas</a>
      <a href="/puntogloton/index.php?route=ventas/create">Nueva Venta</a>
      <a href="/puntogloton/index.php?route=logout">Salir</a>
    <?php else: ?>
      <a href="/puntogloton/index.php?route=auth/login">Login</a>
      <a href="/puntogloton/index.php?route=auth/register">Registro</a>
    <?php endif; ?>
  </div>
</div>
<div class="contenedor">
