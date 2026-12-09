<!DOCTYPE html>
<html>
<title>Álbum de fotos</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/6/w3.css">

<body>

    <div class="w3-container w3-teal">
        <h1>Álbum de fotos</h1>
    </div>

    <form class="w3-container w3-card w3-margin" method="post" action="photo.php" enctype="multipart/form-data">
        <p><input class="w3-input" type="text" name="titulo" placeholder="Título de la foto" required></p>
        <p><input class="w3-input" type="file" name="imagen" required></p>
        <p><button class="w3-button w3-teal" type="submit">Sube la imagen</button></p>
    </form>

    <?php
    // 1. Subir la foto
    if (isset($_FILES["imagen"])) {

        $nombre = $_FILES["imagen"]["name"];
        $titulo = $_POST["titulo"];

        if (str_ends_with($nombre, ".jpg") || str_ends_with($nombre, ".png") || str_ends_with($nombre, ".gif")) {
            $extension = substr($nombre, -4);
            $origen  = $_FILES["imagen"]["tmp_name"];
            $destino = "images/" . $titulo . $extension;
            move_uploaded_file($origen, $destino);
        } else {
            echo '<p class="w3-container w3-text-red">Formato inválido</p>';
        }
    }

    // 2. Mostrar todas las fotos
    echo '<div class="w3-row-padding w3-margin-top">';

    $fotos = scandir("images");
    foreach ($fotos as $foto) {
        if ($foto != "." && $foto != "..") {
            $tituloFoto = substr($foto, 0, -4);

            echo '<div class="w3-third w3-margin-bottom">';
            echo '<div class="w3-card">';
            echo '<img src="images/' . $foto . '" style="width:100%; height:250px; object-fit:cover">';
            echo '<div class="w3-container">';
            echo '<h4>' . $tituloFoto . '</h4>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
    }

    echo '</div>';
    ?>

</body>

</html>