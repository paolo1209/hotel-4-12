<?php
require_once __DIR__.'/config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function mailer_enabled(){
  return defined('MAIL_NOTIFICATIONS_ENABLED') && MAIL_NOTIFICATIONS_ENABLED === true;
}

function mailer_bootstrap_phpmailer(){
  static $bootstrapped = null;
  if($bootstrapped === true){
    return true;
  }
  if($bootstrapped === false){
    return false;
  }
  if(class_exists('PHPMailer\\PHPMailer\\PHPMailer')){
    $bootstrapped = true;
    return true;
  }
  $candidates=[
    __DIR__.'/../PHPMailer-master/src',
    __DIR__.'/PHPMailer-master/src',
    __DIR__.'/../phpmailer/src',
    __DIR__.'/../vendor/phpmailer/phpmailer/src',
  ];
  foreach($candidates as $base){
    if(is_file($base.'/PHPMailer.php') && is_file($base.'/SMTP.php') && is_file($base.'/Exception.php')){
      require_once $base.'/Exception.php';
      require_once $base.'/PHPMailer.php';
      require_once $base.'/SMTP.php';
      $bootstrapped = true;
      return true;
    }
  }
  $bootstrapped = false;
  error_log('PHPMailer no encontrado. Copia la carpeta PHPMailer-master dentro de /hotel o configura la ruta en mailer_bootstrap_phpmailer().');
  return false;
}

function send_smtp_email($toEmail,$toName,$subject,$htmlBody){
  if(!mailer_enabled()){ return false; }
  if(!filter_var($toEmail,FILTER_VALIDATE_EMAIL)){ return false; }
  $host = MAIL_SMTP_HOST ?? '';
  $port = (int)(MAIL_SMTP_PORT ?? 0);
  $username = MAIL_SMTP_USER ?? '';
  $password = MAIL_SMTP_PASS ?? '';
  if(!$host || !$port || !$username || !$password){
    error_log('SMTP sin configurar, correo omitido.');
    return false;
  }
  if(!mailer_bootstrap_phpmailer()){
    return false;
  }
  $encryption = strtolower(MAIL_SMTP_ENCRYPTION ?? 'ssl');
  try{
    $mail = new PHPMailer(true);
    $mail->CharSet = 'UTF-8';
    $mail->isSMTP();
    $mail->Host = $host;
    $mail->Port = $port;
    $mail->SMTPAuth = true;
    $mail->Username = $username;
    $mail->Password = $password;
    if($encryption==='ssl'){
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    }elseif($encryption==='tls'){
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    }
    $fromEmail = MAIL_FROM_EMAIL ?: $username;
    $fromName = MAIL_FROM_NAME ?? '';
    $mail->setFrom($fromEmail,$fromName ?: null);
    $mail->addAddress($toEmail,$toName ?: '');
    $mail->Subject = $subject;
    $mail->isHTML(true);
    $mail->Body = $htmlBody;
    $mail->AltBody = strip_tags(str_replace(['<br>','<br/>','<br />'],"\n",$htmlBody));
    $mail->send();
    return true;
  }catch(Exception $e){
    error_log('Error enviando correo: '.$e->getMessage());
    return false;
  }
}

function send_reservation_email(array $reservation){
  if(!$reservation || empty($reservation['guest_email'])){ return false; }
  $checkIn = $reservation['check_in_formatted'] ?? $reservation['check_in'] ?? '';
  $checkOut = $reservation['check_out_formatted'] ?? $reservation['check_out'] ?? '';
  $reservationId = $reservation['id'] ?? '';
  $roomName = $reservation['room_name'] ?? '';
  $guestName = $reservation['guest_name'] ?? '';
  $paymentMethod = $reservation['payment_method'] ?? '';
  $paymentStatus = $reservation['payment_status'] ?? '';
  $totalAmount = number_format((float)($reservation['total_amount'] ?? 0),2);
  $bodyTemplate = '<div style="font-family:Arial,Helvetica,sans-serif;background:#f4f6f8;padding:24px;">'
    .'<div style="max-width:520px;margin:0 auto;background:#ffffff;border:1px solid #e3e7ec;border-radius:12px;padding:28px;">'
    .'<h1 style="font-size:20px;margin-top:0;color:#111827;">¡Reserva creada!</h1>'
    .'<p style="font-size:14px;color:#374151;margin:6px 0;"><strong>N°:</strong> '.htmlspecialchars((string)$reservationId,ENT_QUOTES,'UTF-8').'</p>'
    .'<p style="font-size:14px;color:#374151;margin:6px 0;"><strong>Habitación:</strong> '.htmlspecialchars((string)$roomName,ENT_QUOTES,'UTF-8').'</p>'
    .'<p style="font-size:14px;color:#374151;margin:6px 0;"><strong>Huésped:</strong> '.htmlspecialchars((string)$guestName,ENT_QUOTES,'UTF-8').'</p>'
    .'<p style="font-size:14px;color:#374151;margin:6px 0;"><strong>Fechas:</strong> '.htmlspecialchars($checkIn,ENT_QUOTES,'UTF-8').' → '.htmlspecialchars($checkOut,ENT_QUOTES,'UTF-8').'</p>'
    .'<p style="font-size:14px;color:#374151;margin:6px 0;"><strong>Método de pago:</strong> '.htmlspecialchars((string)$paymentMethod,ENT_QUOTES,'UTF-8').' ('.htmlspecialchars((string)$paymentStatus,ENT_QUOTES,'UTF-8').')</p>'
    .'<p style="font-size:14px;color:#111827;margin:6px 0;"><strong>Total:</strong> S/ '.htmlspecialchars($totalAmount,ENT_QUOTES,'UTF-8').'</p>'
    .'<p style="font-size:12px;color:#6b7280;margin-top:24px;">Gracias por reservar con el Hotel Costa Azul.</p>'
    .'</div></div>';
  $subject='Reserva creada #'.($reservationId ?: '').' - Hotel Costa Azul';
  try {
    return send_smtp_email($reservation['guest_email'],$guestName,$subject,$bodyTemplate);
  } catch(Throwable $e){
    error_log('Error enviando correo de reserva: '.$e->getMessage());
    return false;
  }
}