<?php
if(session_status()===PHP_SESSION_NONE){ session_start(); }
function csrf_token(){ if(empty($_SESSION['_csrf'])){ $_SESSION['_csrf']=bin2hex(random_bytes(32)); } return $_SESSION['_csrf']; }
function csrf_field(){ echo '<input type="hidden" name="_token" value="'.htmlspecialchars(csrf_token(),ENT_QUOTES,'UTF-8').'">'; }
function csrf_check(){
  if($_SERVER['REQUEST_METHOD']==='POST'){
    $tok = $_POST['_token'] ?? '';
    if(!$tok || !hash_equals($_SESSION['_csrf'] ?? '', $tok)){
      http_response_code(419); echo "CSRF token inválido."; exit;
    }
  }
}
