
<?php
$f = fopen("data/log.txt", "a");
date_default_timezone_set("Europe/Madrid");
$dia= date("d");
$mes= date("m");
$anio= date("Y");
$hora= date("H");
$minutos= date("i");
$segundos= date("s");
$ip=$_SERVER['REMOTE_ADDR'];
$agente = $_SERVER['HTTP_USER_AGENT'];
   if (str_contains($agente, 'Firefox')) {
    $navegador = "Firefox";
} elseif (str_contains($agente, 'Edg/')) {
    $navegador = "Edge";
} elseif (str_contains($agente, 'Chrome')) {
    $navegador = "Chrome";
} elseif (str_contains($agente, 'Safari')) {
    $navegador = "Safari";
} else {
    $navegador = "Otro";
}

$linea = $dia . "#" . $mes . "#" . $anio . "#" . $hora . "#" . $minutos . "#" . $segundos . "#" . $ip . "#" . $navegador . "\n";
fwrite($f,$linea);
fclose($f);

?>

<?php include 'menu.php'; ?>
<h1>Un saludo </h1>