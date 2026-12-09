<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 10</title>
</head>
<body>
    <h1>Mis datos </h1>
    <?php
    $ip = $_SERVER['REMOTE_ADDR'];
   $agente = $_SERVER['HTTP_USER_AGENT'];
   if(str_contains($agente,'Firefox')){
     $navegador="Firefox";
   }
   elseif(str_contains($agente, 'Chrome')){
    $navegador="Chrome";
   }
   else{
    $navegador="Otro navegador";
   }
   
   echo "la ip es : " . $ip . "<br>";
   echo "el navegador es : " . $navegador. "<br>";

  

?>
    
</body>
</html>