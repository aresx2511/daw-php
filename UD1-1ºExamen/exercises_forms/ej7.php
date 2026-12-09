<?php

$peliculas = [
  "Sempre Xonxa " => "hKOiC6maP2c",
  "A esmorga" => "Wekf3PRaR6E",
];

$id=$peliculas[$_POST["Pelicula"]];
$segundos=$_POST["Minuto"]*60+$_POST["Segundo"];
header("Location: https://www.youtube.com/watch?v=" . $id . "&t=" . $segundos);

?>