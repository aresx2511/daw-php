<?php include 'menu.php'; ?>
<form method="post" action="Files02.php">
    <input type="text" name="usuario" >
    <input type="password" name="clave">
    <button type="submit">Entrar</button>
</form>
<?php
$f=fopen("data/users.txt", "r");
$linea=trim(fgets($f));
$partes= explode("#", $linea);
if (isset($_POST["usuario"]) && isset($_POST["clave"])) {
    if(($_POST["usuario"])==$partes[0] && ($_POST["clave"]) ==$partes[1]){
    echo "Bienvenido";
    }

    else{
    echo"Usuario o contraseña incorrectos";
    }
}
fclose($f);


?>