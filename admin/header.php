<?php
require_once __DIR__.'/../inc/auth.php';
require_once __DIR__.'/../inc/functions.php';
require_once __DIR__.'/../inc/security.php'; require_admin();
$BASE = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin · Hotel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/lux/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <style>.offcanvas-start{width:260px}.sidebar-link{display:block;padding:.6rem .75rem;border-radius:.5rem;text-decoration:none}.sidebar-link:hover{background:#f1f3f5}</style>
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <button class="btn btn-outline-light" data-bs-toggle="offcanvas" data-bs-target="#menu"><i class="bi bi-list"></i></button>
    <span class="navbar-brand ms-2">Admin · Hotel</span>
    <a class="btn btn-outline-light" href="<?php echo $BASE; ?>../index.php">Ir al sitio</a>
  </div>
</nav>
<div class="offcanvas offcanvas-start" tabindex="-1" id="menu">
  <div class="offcanvas-header"><h5 class="offcanvas-title">Panel</h5><button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button></div>
  <div class="offcanvas-body">
    <a class="sidebar-link" href="<?php echo $BASE; ?>index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a class="sidebar-link" href="<?php echo $BASE; ?>habitaciones.php"><i class="bi bi-door-open"></i> Habitaciones</a>
    <a class="sidebar-link" href="<?php echo $BASE; ?>reservas.php"><i class="bi bi-calendar-check"></i> Reservas</a>
    <a class="sidebar-link" href="<?php echo $BASE; ?>../logout.php"><i class="bi bi-box-arrow-right"></i> Salir</a>
  </div>
</div>
<main class="py-4"><div class="container">
