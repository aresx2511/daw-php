
<?php
$vueltas = 0;
$lista_numeros=[];
   
while ($vueltas < 6) { 
        
        
        $numero = rand(1, 49); 
        if(!in_array($numero,$lista_numeros)){
         $lista_numeros[]=$numero;
        
        
        $vueltas += 1;   
        
        }
        
         
    }   
 
sort($lista_numeros);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4</title>
</head>
<body>
    <h1>Tus numeros de la bonoloto son</h1>
    <?php foreach($lista_numeros as $p){ ?>
        <p><?php echo $p ;?> </p>
   <?php } ?>
    
</body>.          
</html>.  