<?php
require __DIR__.'/inc/db.php'; require __DIR__.'/inc/functions.php';
$id=(int)($_GET['id']??0);
$stmt=$mysqli->prepare("SELECT r.*, rm.name AS room_name FROM reservations r JOIN rooms rm ON rm.id=r.room_id WHERE r.id=?");
$stmt->bind_param('i',$id); $stmt->execute(); $res=$stmt->get_result(); $row=$res->fetch_assoc(); $stmt->close();
include __DIR__.'/partials/header.php';
?>
<div class="container">
<?php if(!$row): ?><div class="alert alert-danger">Reserva no encontrada.</div>
<?php else: ?>
  <div class="card"><div class="card-body">
    <h1 class="h5 mb-3">¡Reserva creada!</h1>
    <p><strong>N°:</strong> <?php echo (int)$row['id']; ?></p>
    <p><strong>Habitación:</strong> <?php echo h($row['room_name']); ?></p>
    <p><strong>Huésped:</strong> <?php echo h($row['guest_name']); ?></p>
    <p><strong>Fechas:</strong> <?php echo h(date_spanish($row['check_in'])); ?> → <?php echo h(date_spanish($row['check_out'])); ?></p>
    <p><strong>Método de pago:</strong> <?php echo h($row['payment_method']); ?> (<?php echo h($row['payment_status']); ?>)</p>
    <p><strong>Total:</strong> S/ <?php echo number_format($row['total_amount'],2); ?></p>
  </div></div>
<?php endif; ?>
</div>
<?php include __DIR__.'/partials/footer.php'; ?>
