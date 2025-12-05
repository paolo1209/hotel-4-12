<?php
if(session_status()===PHP_SESSION_NONE){ session_start(); }
function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function date_spanish($d){ return (new DateTime($d))->format('d/m/Y'); }
function room_first_photo($mysqli,$room_id){
  $stmt=$mysqli->prepare("SELECT url FROM room_photos WHERE room_id=? ORDER BY sort_order ASC LIMIT 1");
  $stmt->bind_param('i',$room_id); $stmt->execute(); $stmt->bind_result($url);
  if($stmt->fetch()){ $stmt->close(); return $url; } $stmt->close();
  return 'https://picsum.photos/seed/'.intval($room_id).'/900/600';
}
function fetch_rooms($mysqli,$capacity=null,$check_in=null,$check_out=null,$type=null){
  $params=[]; $wheres=["r.is_active=1"]; $types="";
  if($capacity){ $wheres[]="r.capacity >= ?"; $types.="i"; $params[]=$capacity; }
  if($type){ $wheres[]="r.type = ?"; $types.="s"; $params[]=$type; }
  if($check_in && $check_out){
    $wheres[]="NOT EXISTS (SELECT 1 FROM reservations res WHERE res.room_id=r.id AND res.status IN ('pending','confirmed','checkin') AND NOT (res.check_out<=? OR res.check_in>=?))";
    $types .= "ss"; $params[]=$check_in; $params[]=$check_out;
  }
  $sql="SELECT r.* FROM rooms r WHERE ".implode(" AND ",$wheres)." ORDER BY r.base_price ASC";
  $stmt=$mysqli->prepare($sql);
  if(!empty($params)){ $bind=[]; $bind[]=$types; foreach($params as $k=>$v){ $bind[]=&$params[$k]; } call_user_func_array([$stmt,'bind_param'],$bind); }
  $stmt->execute(); $res=$stmt->get_result(); $rooms=$res->fetch_all(MYSQLI_ASSOC); $stmt->close(); return $rooms;
}
function fetch_room_by_slug($mysqli,$slug){
  $stmt=$mysqli->prepare("SELECT * FROM rooms WHERE slug=? AND is_active=1 LIMIT 1");
  $stmt->bind_param('s',$slug); $stmt->execute(); $res=$stmt->get_result(); $r=$res->fetch_assoc(); $stmt->close(); return $r;
}
function fetch_photos($mysqli,$room_id){
  $stmt=$mysqli->prepare("SELECT id,url FROM room_photos WHERE room_id=? ORDER BY sort_order ASC");
  $stmt->bind_param('i',$room_id); $stmt->execute(); $res=$stmt->get_result(); $arr=[]; while($row=$res->fetch_assoc()){ $arr[]=$row; } $stmt->close(); return $arr;
}
function is_room_reserved_today($mysqli,$room_id){
  $stmt=$mysqli->prepare("SELECT 1 FROM reservations WHERE room_id=? AND status IN ('pending','confirmed','checkin') AND CURDATE() BETWEEN check_in AND DATE_SUB(check_out, INTERVAL 1 DAY) LIMIT 1");
  $stmt->bind_param('i',$room_id); $stmt->execute(); $stmt->store_result();
  $busy=$stmt->num_rows>0; $stmt->close(); return $busy;
}
