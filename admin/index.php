<?php
require __DIR__.'/../inc/db.php'; require __DIR__.'/header.php';
$tot_rooms = (int)$mysqli->query("SELECT COUNT(*) c FROM rooms")->fetch_assoc()['c'];
$occ_today = (int)$mysqli->query("SELECT COUNT(DISTINCT room_id) c FROM reservations WHERE status IN ('pending','confirmed','checkin') AND CURDATE() BETWEEN check_in AND DATE_SUB(check_out, INTERVAL 1 DAY)")->fetch_assoc()['c'];
$free_today = $tot_rooms - $occ_today;
$end_2d = (int)$mysqli->query("SELECT COUNT(*) c FROM reservations WHERE status IN ('pending','confirmed','checkin') AND DATE(check_out)=DATE_ADD(CURDATE(), INTERVAL 2 DAY)")->fetch_assoc()['c'];
$q = $mysqli->query("SELECT DATE_FORMAT(created_at,'%Y-%m') ym, SUM(total_amount) total FROM reservations WHERE status IN ('pending','confirmed','checkin','checkout') GROUP BY ym ORDER BY ym ASC");
$labels=[]; $data=[]; while($r=$q->fetch_assoc()){ $labels[]=$r['ym']; $data[]=(float)$r['total']; }
?>
<div class="row g-3">
  <div class="col-md-3"><div class="card"><div class="card-body"><div class="fw-bold">Habitaciones totales</div><div class="display-6"><?php echo $tot_rooms; ?></div></div></div></div>
  <div class="col-md-3"><div class="card"><div class="card-body"><div class="fw-bold">Ocupadas hoy</div><div class="display-6 text-danger"><?php echo $occ_today; ?></div></div></div></div>
  <div class="col-md-3"><div class="card"><div class="card-body"><div class="fw-bold">Libres hoy</div><div class="display-6 text-success"><?php echo $free_today; ?></div></div></div></div>
  <div class="col-md-3"><div class="card"><div class="card-body"><div class="fw-bold">Salen en 2 días</div><div class="display-6"><?php echo $end_2d; ?></div></div></div></div>
</div>
<div class="card mt-4"><div class="card-body"><h2 class="h6">Ingresos por mes</h2><canvas id="chart1" height="80"></canvas></div></div>
<script>const ctx=document.getElementById('chart1'); const chart=new Chart(ctx,{type:'line',data:{labels:<?php echo json_encode($labels); ?>,datasets:[{label:'Ingresos (S/)',data:<?php echo json_encode($data); ?>,tension:0.3,fill:true}]}});</script>
<?php include __DIR__.'/footer.php'; ?>
