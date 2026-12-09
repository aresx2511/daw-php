<?php include 'menu.php'; ?>
<form method="post" action="Files04.php" enctype="multipart/form-data">
    <input type="file" name="imagen">
    <button type="submit">Sube la imagen</button>
</form>

<?php

if (isset($_FILES["imagen"])) {
    $nombre = $_FILES["imagen"]["name"];

    if (str_ends_with($nombre, ".jpg") || str_ends_with($nombre, ".png") || str_ends_with($nombre, ".gif")) {
        $origen  = $_FILES["imagen"]["tmp_name"];
        $destino = "images/" . $nombre;
        move_uploaded_file($origen, $destino);
        echo "Imagen guardada";
    } else {
        echo "Formato incorrecto. Solo se permiten jpg, png o gif";
    }
}
?>