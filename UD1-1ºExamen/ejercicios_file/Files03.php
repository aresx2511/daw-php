<?php include 'menu.php'; ?>
<form method="post" action="Files03.php">
    <input type="text" name="url">
    <button type="submit">Abrir url</button>
</form>


<?php


if (isset($_POST["url"])) {
    $f = fopen($_POST["url"], "r");
    echo "<table border='1'>";
    echo "<tr><th> enlaces </th></tr>";
    while (($linea = fgets($f)) !== false) {
        if (str_contains($linea, "<a ")) {
            echo "<tr><td>" . $linea . "</td></tr>";
        }
    }
    echo "</table>";
    fclose($f);
}






?>