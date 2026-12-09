<form method="post" action="insertar.php">
    <input type="text" name="Nombre">
    <input type="text" name="Número de teléfono">
    <button type="submit">Insertar</button>
</form>


<?php


if (isset($_POST["Nombre"]) && isset($_POST["Número de teléfono"])) {
    $myFile = fopen("data/agenda.txt", "a");

    if (!strlen($_POST["Número de teléfono"]) === 9) {

        echo "Error bien no has puesto nombre o tu telefono no tiene 9 digitos" . "<br>";
    }

    $nombre = $_POST["Nombre"];
    $telefono = $_POST["Número de teléfono"];
    fwrite($myFile, $nombre . ";" . $telefono . "\n");
    fclose($myFile);
}







?>
<?php include 'index.php' ?>;