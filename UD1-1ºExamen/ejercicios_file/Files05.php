<?php include 'menu.php'; ?>
<br>
<?php
$imagenes = scandir("images");

foreach ($imagenes as $imagen) {
    if ($imagen != "." && $imagen != "..") {
        echo '<img src="images/' . $imagen . '" width="200">';
    }
}
?>