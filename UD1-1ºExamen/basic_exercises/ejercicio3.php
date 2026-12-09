<?php
$a="ares";
$b="miguelón";
$c="luisa";
$palabras=[$a,$b,$c];
usort($palabras,function($x,$y){
    return mb_strlen($x) <=> mb_strlen($y);
});


?>



<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 3</title>
</head>
<body>
    <?php foreach($palabras as $p){?>
      <p> <?php echo $p . " y su longitud es " .mb_strlen($p); ?> </p>
   <?php } ?>

   
     
</body>
</html>