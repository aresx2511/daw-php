<?php
 $titulo="Area de un triangulo";
 $base=12.5;
 $altura=5.5;
 $area=($base*$altura)/2;

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area </title>
</head>
   

<body>
      <h1><?php echo $titulo ; ?> </h1>
     <p><?php echo "La area de un triangulo se calcula: ( " . $base . " x " . $altura . ") /2  :  " . $area; ?> </p>
</body>
</html>