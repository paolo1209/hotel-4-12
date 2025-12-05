<?php
require __DIR__.'/inc/db.php'; require __DIR__.'/inc/functions.php'; require __DIR__.'/inc/security.php';
$slug=$_GET['slug']??''; $check_in=$_GET['check_in']??''; $check_out=$_GET['check_out']??''; $guests=isset($_GET['guests'])?(int)$_GET['guests']:1;
$room = fetch_room_by_slug($mysqli,$slug); if(!$room){ http_response_code(404); echo "Habitación no encontrada."; exit; }
$photos = fetch_photos($mysqli,$room['id']); include __DIR__.'/partials/header.php';
?>
<div class="container">
  <div class="row g-4">
    <div class="col-md-7">
      <?php if($photos): ?><div id="carouselPhotos" class="carousel slide mb-3" data-bs-ride="carousel"><div class="carousel-inner"><?php foreach($photos as $i=>$p): ?><div class="carousel-item <?php echo $i===0?'active':''; ?>"><img src="<?php echo h($p['url']); ?>" class="d-block w-100 rounded" alt="foto"></div><?php endforeach; ?></div><button class="carousel-control-prev" type="button" data-bs-target="#carouselPhotos" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button><button class="carousel-control-next" type="button" data-bs-target="#carouselPhotos" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button></div><?php endif; ?>
      <h1 class="h4"><?php echo h($room['name']); ?></h1>
      <p class="text-muted small mb-2"><?php echo (int)$room['capacity']; ?> huéspedes · <?php echo h(ucfirst($room['type'])); ?></p>
      <p><?php echo nl2br(h($room['description'])); ?></p>
      <p><?php $am=json_decode($room['amenities']??'[]',true)?:[]; foreach(['wifi','tv','bano','bano_ducha','jacuzzi'] as $a){ if(in_array($a,$am)) echo '<span class="badge bg-secondary me-1">'.h(strtoupper(str_replace('_','+',$a))).'</span>'; } ?></p>
    </div>
    <div class="col-md-5"><div class="card"><div class="card-body">
      <div class="d-flex justify-content-between align-items-center"><div><strong>S/ <?php echo number_format($room['base_price'],2); ?></strong> <span class="text-muted small">/ noche</span></div></div><hr>
      <?php if(REQUIRE_LOGIN_FOR_BOOKING && empty($_SESSION['uid'])): ?>
        <div class="alert alert-info">Debes <a href="<?php echo $BASE; ?>login.php">iniciar sesión</a> o <a href="<?php echo $BASE; ?>register.php">registrarte</a> para reservar.</div>
      <?php else: ?>
      <form method="post" action="<?php echo $BASE; ?>reservar.php"><?php csrf_field(); ?><input type="hidden" name="room_id" value="<?php echo (int)$room['id']; ?>">
        <div class="mb-2"><label class="form-label">Check-in</label><input type="date" name="check_in" class="form-control" value="<?php echo h($check_in); ?>" required></div>
        <div class="mb-2"><label class="form-label">Check-out</label><input type="date" name="check_out" class="form-control" value="<?php echo h($check_out); ?>" required></div>
        <div class="mb-2"><label class="form-label">Huéspedes</label><input type="number" name="guests" class="form-control" min="1" value="<?php echo h($guests); ?>" required></div>
        <div class="mb-2"><label class="form-label">Nombre completo</label><input type="text" name="guest_name" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">Email</label><input type="email" name="guest_email" class="form-control"></div>
        <div class="mb-2"><label class="form-label">Teléfono</label><input type="text" name="guest_phone" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Método de pago</label><select name="payment_method" class="form-select" required><option value="efectivo">Efectivo</option><option value="tarjeta">Tarjeta</option><option value="transferencia">Transferencia</option></select></div>
        <button class="btn btn-primary w-100">Reservar</button></form>
      <?php endif; ?>
    </div></div></div>
  </div>
</div>
<?php include __DIR__.'/partials/footer.php'; ?>
