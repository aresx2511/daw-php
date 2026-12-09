
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 9</title>
</head>

<body>

<h1>Alumnos y notas</h1>

<?php
echo "<h2> Ordenado por nombre </h2>";
$alumnos = [
    "Juan" => 7,
    "Pedro" => 4,
    "Ana" => 9,
    "Lucía" => 3,
    "Carlos" => 6
];

ksort($alumnos);

foreach ($alumnos as $nombre => $nota) {
    echo $nombre . ": " . $nota . "<br>";
}



echo "<h2> Ordenado de mayor a menor nota </h2>";
arsort($alumnos);

foreach ($alumnos as $nombre => $nota) {
    echo $nombre . ": " . $nota . "<br>";
}
?>



</body>
</html>

