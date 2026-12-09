




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 7</title>
</head>
<body>
    <?php
$numero=4;
$factorial=1;

for($i=1;$i <= $numero; $i++){
    $factorial*=$i;
}
echo "el factorial de ". $numero ." es "  . $factorial. "<br>";

?>




<?php
$numero2 = 4;
$factorial2 = 1;


$i = $numero2; 


while ($i >= $numero) {
    
    $factorial2 *= $i;
    
    
    $i++; 
}

echo "El factorial de " . $numero2 . " es " . $factorial2 . "<br>";
?>

<?php
$numero3 = 4;
$factorial3 = 1;

$i = $numero3; 

do {
    
    $factorial *= $i;
    $i++; 
    

} while ($i >= $numero); 

echo "El factorial de " . $numero3 . " es " . $factorial3;
?>
    
</body>
</html>