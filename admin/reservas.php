<?php
require_once __DIR__.'/../inc/db.php'; require_once __DIR__.'/../inc/auth.php'; require_once __DIR__.'/../inc/security.php'; require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); $id=(int)($_POST['id']??0); $status=$_POST['status']??'pending'; $st=$mysqli->prepare("UPDATE reservations SET status=? WHERE id=?"); $st->bind_param('si',$status,$id); $st->execute(); $st->close(); header('Location: reservas.php'); exit; }
include __DIR__.'/header.php'; ?>
<h1 class="h5 mb-3">Reservas</h1>
<table class="table table-striped table-sm align-middle"><thead><tr><th>#</th><th>Habitación</th><th>Huésped</th><th>Fechas</th><th>Total</th><th>Estado</th><th>Acción</th></tr></thead><tbody>
<?php $q=$mysqli->query("SELECT r.*, rm.name room FROM reservations r JOIN rooms rm ON rm.id=r.room_id ORDER BY r.id DESC"); while($row=$q->fetch_assoc()): ?>
<tr><td><?php echo (int)$row['id']; ?></td><td><?php echo h($row['room']); ?></td><td><?php echo h($row['guest_name']); ?></td><td><?php echo h($row['check_in']); ?> → <?php echo h($row['check_out']); ?></td><td>S/ <?php echo number_format($row['total_amount'],2); ?></td><td><span class="badge bg-secondary"><?php echo h($row['status']); ?></span></td><td>
  <form method="post" class="d-flex gap-1 align-items-center"><?php csrf_field(); ?><input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
    <select name="status" class="form-select form-select-sm" style="width:auto"><?php foreach(['pending','confirmed','checkin','checkout','canceled'] as $st): ?><option value="<?php echo $st; ?>" <?php echo $st===$row['status']?'selected':''; ?>><?php echo $st; ?></option><?php endforeach; ?></select>
    <button class="btn btn-sm btn-dark">Guardar</button></form></td></tr>
<?php endwhile; ?></tbody></table>
<?php include __DIR__.'/footer.php'; ?>
