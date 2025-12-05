<?php
require __DIR__.'/inc/db.php'; require __DIR__.'/inc/functions.php'; require __DIR__.'/inc/security.php'; require __DIR__.'/inc/mailer.php';
csrf_check();
if(REQUIRE_LOGIN_FOR_BOOKING && empty($_SESSION['uid'])){ header('Location: login.php'); exit; }
if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: index.php'); exit; }
$room_id=(int)($_POST['room_id']??0); $check_in=$_POST['check_in']??''; $check_out=$_POST['check_out']??''; $guests=(int)($_POST['guests']??1);
$guest_name=trim($_POST['guest_name']??''); $guest_email=trim($_POST['guest_email']??''); $guest_phone=trim($_POST['guest_phone']??''); $payment_method=$_POST['payment_method']??'efectivo';
if(!$room_id||!$check_in||!$check_out||!$guest_name){ http_response_code(422); echo "Datos incompletos."; exit; }
$stmt=$mysqli->prepare("SELECT id,name,base_price FROM rooms WHERE id=? AND is_active=1"); $stmt->bind_param('i',$room_id); $stmt->execute(); $res=$stmt->get_result(); $room=$res->fetch_assoc(); $stmt->close();
if(!$room){ http_response_code(404); echo "Habitación no disponible."; exit; }
$sql="SELECT 1 FROM reservations WHERE room_id=? AND status IN ('pending','confirmed','checkin') AND NOT (check_out<=? OR check_in>=?) LIMIT 1";
$stmt=$mysqli->prepare($sql); $stmt->bind_param('iss',$room_id,$check_in,$check_out); $stmt->execute(); $stmt->store_result(); if($stmt->num_rows>0){ $stmt->close(); http_response_code(409); echo "Fechas no disponibles."; exit; } $stmt->close();
$di=new DateTime($check_in); $do=new DateTime($check_out); $nights=$di->diff($do)->days; if($nights<=0){ http_response_code(422); echo "Rango de fechas inválido."; exit; }
$total=$nights*(float)$room['base_price'];
$stmt=$mysqli->prepare("INSERT INTO reservations (room_id,check_in,check_out,guests,guest_name,guest_email,guest_phone,total_amount,status,payment_method,payment_status,created_at) VALUES (?,?,?,?,?,?,?,?, 'pending', ?, 'pending', NOW())");
$stmt->bind_param('ississsds',$room_id,$check_in,$check_out,$guests,$guest_name,$guest_email,$guest_phone,$total,$payment_method);
$stmt->execute(); $res_id=$stmt->insert_id; $stmt->close();

$reservation_email_payload=[
  'id'=>$res_id,
  'room_name'=>$room['name']??'',
  'guest_name'=>$guest_name,
  'guest_email'=>$guest_email,
  'check_in'=>$check_in,
  'check_out'=>$check_out,
  'check_in_formatted'=>date_spanish($check_in),
  'check_out_formatted'=>date_spanish($check_out),
  'payment_method'=>$payment_method,
  'payment_status'=>'pending',
  'total_amount'=>$total,
];
if(!empty($guest_email)){
  send_reservation_email($reservation_email_payload);
}

header("Location: confirmacion.php?id=".$res_id); exit;