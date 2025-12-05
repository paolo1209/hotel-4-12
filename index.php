<?php
require __DIR__.'/inc/db.php'; require __DIR__.'/inc/functions.php'; require __DIR__.'/inc/security.php';
include __DIR__.'/partials/header.php';
$featured = fetch_rooms($mysqli, null, null, null, null); $featured = array_slice($featured,0,6);
?>
<div class="container">
  <div class="p-4 p-md-5 mb-4 bg-light rounded-3">
    <h1 class="display-6 fw-bold mb-2">Bienvenido al Hotel Costa Azul</h1>
    <p class="lead mb-4">Reserva directo con el hotel. Mejor tarifa garantizada.</p>
    <form class="row g-2" method="get" action="<?php echo $BASE; ?>habitaciones.php">
      <div class="col-sm-3"><label class="form-label">Check-in</label><input type="date" name="check_in" class="form-control" required></div>
      <div class="col-sm-3"><label class="form-label">Check-out</label><input type="date" name="check_out" class="form-control" required></div>
      <div class="col-sm-2"><label class="form-label">Huéspedes</label><input type="number" name="guests" min="1" value="2" class="form-control" required></div>
      <div class="col-sm-3"><label class="form-label">Tipo</label>
        <select name="type" class="form-select"><option value="">Cualquiera</option><option>individual</option><option>doble</option><option>familiar</option></select></div>
      <div class="col-sm-1 d-grid align-items-end"><button class="btn btn-primary mt-sm-4">Buscar</button></div>
    </form>
  </div>

  <h2 class="h4 mb-3">Habitaciones</h2>
  <div class="row g-3">
    <?php foreach($featured as $r): $busy = is_room_reserved_today($mysqli, $r['id']); ?>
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
            <a href="<?php echo $BASE; ?>habitacion.php?slug=<?php echo urlencode($r['slug']); ?>" class="btn btn-outline-primary mt-2 w-100" <?php echo $busy?'disabled':''; ?>>Ver detalles</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <hr class="my-5">
  <div id="contacto" class="row g-4">
    <div class="col-md-6">
      <h2 class="h5">Contacto</h2>
      <p class="mb-1"><i class="bi bi-telephone"></i> (01) 555-4421</p>
      <p class="mb-1"><i class="bi bi-whatsapp"></i> +51 934 074 952</p>
      <p class="mb-1"><i class="bi bi-envelope"></i> reservas@hotelcostaazul.com</p>
      <p class="small text-muted">Av. Costanera 123, Paita, Piura</p>
    </div>
    <div class="col-md-6">
      <img src="https://www.laspaginasamarillasencolombia.com/wp-content/uploads/2021/02/HOTEL_COSTA_AZUL_fondo.jpg" class="w-100 rounded" alt="Mapa">
    </div>
  </div>
</div>
<?php include __DIR__.'/partials/footer.php'; ?>
