<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Todas las tablas de multiplicar </h2>
    <pre>
<?php
for($i=1;$i<=10; $i++){
     for($j=1;$j<=10; $j++){

     $resultado = $i * $j;
           echo  str_pad($resultado, 4, " ", STR_PAD_LEFT) ; 
    }
     echo "<br>";
}




?>
    </pre>
</body>
</html>