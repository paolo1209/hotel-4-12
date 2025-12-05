<?php
require __DIR__.'/inc/db.php'; require __DIR__.'/inc/auth.php'; require __DIR__.'/inc/security.php';
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); $email=trim($_POST['email']??''); $pass=trim($_POST['password']??''); if(login($mysqli,$email,$pass)){
  if(in_array($_SESSION['role'], ['admin','recepcion'])){ header('Location: admin/index.php'); exit; }
  header('Location: index.php'); exit; } $error="Credenciales inválidas."; }
$BASE=rtrim(dirname($_SERVER['SCRIPT_NAME']),'/\\').'/';
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Ingresar</title><link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/lux/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-5"><div class="row justify-content-center"><div class="col-md-5"><div class="card shadow-sm"><div class="card-body">
<h1 class="h5 mb-3">Ingresar</h1><?php if(!empty($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<form method="post"><?php csrf_field(); ?><div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div><div class="mb-3"><label class="form-label">Contraseña</label><input type="password" name="password" class="form-control" required></div><button class="btn btn-dark w-100">Entrar</button></form>
<div class="text-center small text-muted mt-2"><a href="<?php echo $BASE; ?>register.php">Crear cuenta</a> · <a href="<?php echo $BASE; ?>index.php">Volver</a></div>
</div></div></div></div></div></body></html>
