
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 8</title>
</head>

<body>

<h1>Alumnos y notas</h1>

<?php

$alumnos = [
    "Juan" => 7,
    "Pedro" => 4,
    "Ana" => 9,
    "Lucía" => 3,
    "Carlos" => 6
];

foreach ($alumnos as $nombre => $nota) {
    echo $nombre . ": " . $nota . "<br>";
}

$suma = 0;

foreach ($alumnos as $nota) {
    $suma = $suma + $nota;
}

$media = $suma / count($alumnos);

$maxima = max($alumnos);

$suspensos = 0;

foreach ($alumnos as $nota) {
    if ($nota < 5) {
        $suspensos++;
    }
}

echo "<h2>Resultados</h2>";
echo "Nota media: " . $media . "<br>";
echo "Nota máxima: " . $maxima . "<br>";
echo "Número de suspensos: " . $suspensos;

?>

</body>
</html>
```
