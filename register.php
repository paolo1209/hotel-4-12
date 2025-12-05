<?php
require __DIR__.'/inc/db.php'; require __DIR__.'/inc/auth.php'; require __DIR__.'/inc/security.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check(); $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $pass=trim($_POST['password']??''); $pass2=trim($_POST['password2']??'');
  if(!$name||!$email||!$pass||$pass!==$pass2){ $error="Completa los campos y verifica la contraseña."; }
  else { if(register_user($mysqli,$name,$email,$pass)){ login($mysqli,$email,$pass); header('Location: index.php'); exit; } $error="No se pudo registrar (¿email en uso?)."; }
}
$BASE=rtrim(dirname($_SERVER['SCRIPT_NAME']),'/\\').'/';
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Registro</title><link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/lux/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-5"><div class="row justify-content-center"><div class="col-md-6"><div class="card shadow-sm"><div class="card-body">
<h1 class="h5 mb-3">Crear cuenta</h1><?php if(!empty($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<form method="post"><?php csrf_field(); ?><div class="mb-3"><label class="form-label">Nombre</label><input name="name" class="form-control" required></div><div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div><div class="mb-3"><label class="form-label">Contraseña</label><input type="password" name="password" class="form-control" required></div><div class="mb-3"><label class="form-label">Repetir contraseña</label><input type="password" name="password2" class="form-control" required></div><button class="btn btn-dark w-100">Registrarme</button></form>
<div class="text-center small text-muted mt-2"><a href="<?php echo $BASE; ?>login.php">Ya tengo cuenta</a></div>
</div></div></div></div></div></body></html>
