<?php
$user = $_GET['user'];
$user_minusculas=strtolower($user);
$password = $_GET['password'];
$vocales = ['a', 'e', 'i', 'o', 'u'];
$valido =true;
foreach ($vocales as $v) {
  if (strpos($user_minusculas, $v) !== false && strpos($password, $v) !== false) {
    $valido=false;
  } 

  }

  if($valido){
    echo  '<a href="imagenes/images.png" download>Descargar imagen</a>';
  }
  else{
    echo "User or pass incorrect";
  }
?>