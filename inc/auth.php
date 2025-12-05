<?php
if(session_status()===PHP_SESSION_NONE){ session_start(); }
function find_user_by_email($mysqli,$email){
  $stmt=$mysqli->prepare("SELECT id,name,email,pass,role FROM users WHERE email=? LIMIT 1");
  $stmt->bind_param('s',$email); $stmt->execute(); $res=$stmt->get_result();
  $u=$res->fetch_assoc(); $stmt->close(); return $u;
}
function login($mysqli,$email,$password){
  $u=find_user_by_email($mysqli,$email); if(!$u) return false;
  $hash=$u['pass']; $ok=false;
  if(strlen($hash)>0 && $hash[0]==='$'){ $ok=password_verify($password,$hash); }
  else{ if($password===$hash || hash('sha256',$password)===$hash){ $ok=true; $new=password_hash($password,PASSWORD_DEFAULT); $st=$mysqli->prepare("UPDATE users SET pass=? WHERE id=?"); $st->bind_param('si',$new,$u['id']); $st->execute(); $st->close(); } }
  if(!$ok) return false;
  $_SESSION['uid']=(int)$u['id']; $_SESSION['role']=$u['role']; $_SESSION['name']=$u['name']; $_SESSION['email']=$u['email'];
  return true;
}
function register_user($mysqli,$name,$email,$password){
  $hash=password_hash($password,PASSWORD_DEFAULT); $role='cliente';
  $stmt=$mysqli->prepare("INSERT INTO users (name,email,pass,role) VALUES (?,?,?,?)");
  $stmt->bind_param('ssss',$name,$email,$hash,$role);
  $ok=$stmt->execute(); $stmt->close(); return $ok;
}
function require_admin(){
  if(empty($_SESSION['uid']) || !in_array($_SESSION['role'],['admin','recepcion'])){
    header('Location: ../login.php'); exit;
  }
}
function logout(){ session_destroy(); }
