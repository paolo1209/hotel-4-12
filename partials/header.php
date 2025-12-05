<?php
if(session_status()===PHP_SESSION_NONE){ session_start(); }
$BASE = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hotel Costa Azul</title>
  <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/lux/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="<?php echo $BASE; ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?php echo $BASE; ?>index.php">Hotel Costa Azul</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarsExample">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?php echo $BASE; ?>index.php">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $BASE; ?>habitaciones.php">Habitaciones</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $BASE; ?>index.php#contacto">Contacto</a></li>
        <?php if(empty($_SESSION['uid'])): ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo $BASE; ?>login.php"><i class="bi bi-box-arrow-in-right"></i> Ingresar</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo $BASE; ?>register.php"><i class="bi bi-person-plus"></i> Registro</a></li>
        <?php else: ?>
          <?php if(in_array($_SESSION['role'], ['admin','recepcion'])): ?>
            <li class="nav-item"><a class="nav-link" href="<?php echo $BASE; ?>admin/index.php"><i class="bi bi-speedometer2"></i> Admin</a></li>
          <?php endif; ?>
          <li class="nav-item"><span class="nav-link disabled">Hola, <?php echo h($_SESSION['name']); ?></span></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo $BASE; ?>logout.php"><i class="bi bi-box-arrow-right"></i> Salir</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<a href="https://wa.me/51934074952" class="wa-fab" target="_blank" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
<main class="py-4">
