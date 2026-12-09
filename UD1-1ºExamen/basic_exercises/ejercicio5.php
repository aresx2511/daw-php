<?php
$dia_nac=25;
$mes_nac=11;
$año_nac=2005;
$dia_nacimiento = new DateTime("$año_nac-$mes_nac-$dia_nac");
$dia_actual= new DateTime();
$años=$dia_actual->diff($dia_nacimiento)->y;



?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ejercicio5</title>
</head>
<body> 
    <p><?php echo "La edad calculad es :  " . $años ; ?> </p>
    
</body>
</html>