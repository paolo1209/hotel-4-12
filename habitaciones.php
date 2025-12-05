<?php
require __DIR__.'/inc/db.php'; require __DIR__.'/inc/functions.php';
include __DIR__.'/partials/header.php';
$check_in=$_GET['check_in']??null; $check_out=$_GET['check_out']??null; $guests=isset($_GET['guests'])?(int)$_GET['guests']:null; $type=$_GET['type']??null;
$rooms = fetch_rooms($mysqli,$guests,$check_in,$check_out,$type);
?>
<div class="container">
  <h1 class="h4 mb-3">Habitaciones disponibles</h1>
  <form class="row g-2 mb-3" method="get" action="<?php echo $BASE; ?>habitaciones.php">
    <div class="col-sm-3"><label class="form-label">Check-in</label><input type="date" name="check_in" class="form-control" value="<?php echo h($check_in); ?>"></div>
    <div class="col-sm-3"><label class="form-label">Check-out</label><input type="date" name="check_out" class="form-control" value="<?php echo h($check_out); ?>"></div>
    <div class="col-sm-2"><label class="form-label">Huéspedes</label><input type="number" name="guests" class="form-control" min="1" value="<?php echo h($guests ?? 2); ?>"></div>
    <div class="col-sm-3"><label class="form-label">Tipo</label>
      <select name="type" class="form-select"><option value="">Cualquiera</option><?php foreach(['individual','doble','familiar'] as $op): ?><option value="<?php echo $op; ?>" <?php echo $op===$type?'selected':''; ?>><?php echo ucfirst($op); ?></option><?php endforeach; ?></select></div>
    <div class="col-sm-1 d-grid align-items-end"><button class="btn btn-primary mt-sm-4">Filtrar</button></div>
  </form>

  <div class="row g-3">
    <?php if(!$rooms): ?><div class="col-12"><div class="alert alert-warning">No hay habitaciones para los criterios seleccionados.</div></div><?php endif; ?>
    <?php foreach($rooms as $r): $busy=is_room_reserved_today($mysqli,$r['id']); ?>
      <div class="col-md-4">
        <div class="card h-100 shadow-sm <?php echo $busy?'room-busy':''; ?>">
          <div class="position-relative">
            <img src="<?php echo h(room_first_photo($mysqli,$r['id'])); ?>" class="card-img-top" alt="foto">
            <?php if($busy): ?><span class="busy-badge">Reservada</span><?php endif; ?>
          </div>
          <div class="card-body">
            <h3 class="h6 mb-1"><?php echo h($r['name']); ?></h3>
            <div class="text-muted small mb-2"><?php echo (int)$r['capacity']; ?> huéspedes · <?php echo h(ucfirst($r['type'])); ?></div>
            <div class="fw-semibold">S/ <?php echo number_format($r['base_price'],2); ?> <span class="text-muted small">/noche</span></div>
            <a href="<?php echo $BASE; ?>habitacion.php?slug=<?php echo urlencode($r['slug']); ?>&check_in=<?php echo h($check_in); ?>&check_out=<?php echo h($check_out); ?>&guests=<?php echo h($guests); ?>" class="btn btn-outline-primary mt-2 w-100" <?php echo $busy?'disabled':''; ?>>Ver detalles</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__.'/partials/footer.php'; ?>
