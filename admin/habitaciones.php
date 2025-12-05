<?php
require_once __DIR__.'/../inc/db.php'; require_once __DIR__.'/../inc/auth.php'; require_once __DIR__.'/../inc/security.php'; require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check(); $action=$_POST['action']??'save';
  if($action==='delete'){ $id=(int)$_POST['id']; $mysqli->query("DELETE FROM rooms WHERE id=".$id); header('Location: habitaciones.php'); exit; }
  $id=(int)($_POST['id']??0); $name=trim($_POST['name']??''); $slug=trim($_POST['slug']??''); $type=trim($_POST['type']??'doble'); $cap=(int)($_POST['capacity']??2); $price=(float)($_POST['base_price']??0); $desc=trim($_POST['description']??''); $is_active=isset($_POST['is_active'])?1:0;
  $amen=$_POST['amenities']??[]; $amen_json=json_encode(array_values($amen));
  if($id>0){ $st=$mysqli->prepare("UPDATE rooms SET name=?,slug=?,type=?,capacity=?,base_price=?,amenities=?,description=?,is_active=? WHERE id=?"); $st->bind_param('sssidsiii',$name,$slug,$type,$cap,$price,$amen_json,$desc,$is_active,$id); }
  else{ $st=$mysqli->prepare("INSERT INTO rooms (name,slug,type,capacity,base_price,amenities,description,is_active) VALUES (?,?,?,?,?,?,?,?)"); $st->bind_param('sssidsii',$name,$slug,$type,$cap,$price,$amen_json,$desc,$is_active); }
  $st->execute(); if($id==0){ $id=$st->insert_id; } $st->close();
  if(!empty($_FILES['photos']['name'][0])){
    $uploadDir = __DIR__ . '/../assets/img/uploads'; @mkdir($uploadDir,0777,True);
    foreach($_FILES['photos']['name'] as $k=>$fname){
      if($_FILES['photos']['error'][$k]===UPLOAD_ERR_OK){
        $tmp=$_FILES['photos']['tmp_name'][$k]; $ext=strtolower(pathinfo($fname, PATHINFO_EXTENSION));
        if(!in_array($ext,['jpg','jpeg','png','gif','webp'])) continue;
        $new=uniqid('room_').'.'.$ext; $dest=$uploadDir.DIRECTORY_SEPARATOR.$new;
        if(move_uploaded_file($tmp,$dest)){ $url='assets/img/uploads/'.$new; $st=$mysqli->prepare("INSERT INTO room_photos (room_id,url,sort_order) VALUES (?,?,1)"); $st->bind_param('is',$id,$url); $st->execute(); $st->close(); }
      }
    }
  }
  header('Location: habitaciones.php?edit='.$id); exit;
}
$edit=null; if(isset($_GET['edit'])){ $id=(int)$_GET['edit']; $res=$mysqli->query("SELECT * FROM rooms WHERE id=".$id); $edit=$res->fetch_assoc(); }
include __DIR__.'/header.php'; ?>
<div class="row g-4">
  <div class="col-md-5"><div class="card"><div class="card-body">
    <h2 class="h6 mb-3"><?php echo $edit?'Editar':'Nueva'; ?> habitación</h2>
    <form method="post" enctype="multipart/form-data"><?php csrf_field(); ?><input type="hidden" name="id" value="<?php echo (int)($edit['id']??0); ?>">
      <div class="mb-2"><label class="form-label">Nombre</label><input name="name" class="form-control" value="<?php echo h($edit['name']??''); ?>" required></div>
      <div class="mb-2"><label class="form-label">Slug</label><input name="slug" class="form-control" value="<?php echo h($edit['slug']??''); ?>" required></div>
      <div class="mb-2"><label class="form-label">Tipo</label><select name="type" class="form-select"><option value="individual" <?php echo (($edit['type']??'')==='individual')?'selected':''; ?>>Individual</option><option value="doble" <?php echo (($edit['type']??'')==='doble')?'selected':''; ?>>Doble</option><option value="familiar" <?php echo (($edit['type']??'')==='familiar')?'selected':''; ?>>Familiar</option></select></div>
      <div class="mb-2"><label class="form-label">Capacidad</label><input type="number" name="capacity" class="form-control" min="1" value="<?php echo h($edit['capacity']??2); ?>"></div>
      <div class="mb-2"><label class="form-label">Precio base (S/)</label><input type="number" step="0.01" name="base_price" class="form-control" value="<?php echo h($edit['base_price']??0); ?>"></div>
      <div class="mb-2"><label class="form-label">Descripción</label><textarea name="description" class="form-control" rows="3"><?php echo h($edit['description']??''); ?></textarea></div>
      <div class="mb-2"><label class="form-label">Amenidades</label><div class="d-flex flex-wrap gap-3">
        <?php $am=json_decode($edit['amenities'] ?? '[]', true) ?: []; foreach(['wifi'=>'Wifi','tv'=>'TV','bano'=>'Baño','bano_ducha'=>'Baño + Ducha','jacuzzi'=>'Jacuzzi'] as $k=>$lbl): ?>
          <label class="form-check"><input class="form-check-input" type="checkbox" name="amenities[]" value="<?php echo $k; ?>" <?php echo in_array($k,$am)?'checked':''; ?>> <?php echo $lbl; ?></label>
        <?php endforeach; ?>
      </div></div>
      <div class="mb-2"><label class="form-label">Imágenes (múltiples)</label><input type="file" name="photos[]" class="form-control" accept="image/*" multiple></div>
      <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_active" id="ia" <?php echo !empty($edit['is_active'])?'checked':''; ?>><label class="form-check-label" for="ia">Activa</label></div>
      <button class="btn btn-dark w-100">Guardar</button>
    </form>
    <?php if($edit): ?><form method="post" class="mt-2" onsubmit="return confirm('¿Eliminar habitación?');"><?php csrf_field(); ?><input type="hidden" name="id" value="<?php echo (int)$edit['id']; ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-outline-danger w-100">Eliminar</button></form><?php endif; ?>
  </div></div></div>
  <div class="col-md-7">
    <h2 class="h6 mb-3">Listado</h2>
    <table class="table table-sm table-striped align-middle"><thead><tr><th>#</th><th>Nombre</th><th>Tipo</th><th>Cap.</th><th>Precio</th><th>Estado</th><th></th></tr></thead><tbody>
    <?php $q=$mysqli->query("SELECT * FROM rooms ORDER BY id DESC"); while($r=$q->fetch_assoc()): ?>
      <tr><td><?php echo (int)$r['id']; ?></td><td><?php echo h($r['name']); ?></td><td><?php echo h($r['type']); ?></td><td><?php echo (int)$r['capacity']; ?></td><td>S/ <?php echo number_format($r['base_price'],2); ?></td><td><?php echo $r['is_active']?'Activa':'Inactiva'; ?></td><td><a class="btn btn-sm btn-outline-dark" href="?edit=<?php echo (int)$r['id']; ?>">Editar</a></td></tr>
    <?php endwhile; ?></tbody></table>
  </div>
</div>
<?php include __DIR__.'/footer.php'; ?>
