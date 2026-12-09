<?php
//aqui creo las variables
$name="Ares Álvarez Parada";
$age=20;
$favourite_city="Roma";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio1</title>
</head>
<body>
    <h1>Informacion personal </h1>
   <?php //aqui muestro las variables creadas ?>
    <p><?php echo "Mi nombre es:   $name";?> </p>
    <p><?php echo "Mi edad es : $age";?> </p>
    <p><?php echo "Mi ciudad favorita es:  $favourite_city";?> </p>
    
</body>
</html>