<?php
require_once __DIR__.'/config.php';

if(!extension_loaded('mysqli')){
  http_response_code(500);
  echo "La extensión MySQLi no está habilitada en el servidor.";
  exit;
}

$mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if($mysqli->connect_errno){
  http_response_code(500);
  echo "Error de conexión a la base de datos.";
  exit;
}

if(method_exists($mysqli,'set_charset')){
  $mysqli->set_charset(DB_CHARSET);
} elseif(function_exists('mysqli_set_charset')) {
  mysqli_set_charset($mysqli, DB_CHARSET);
} else {
  $mysqli->query("SET NAMES '".$mysqli->real_escape_string(DB_CHARSET)."'");
}