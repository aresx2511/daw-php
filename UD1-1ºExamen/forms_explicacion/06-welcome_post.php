<html>
<body>

<?php
$day=(int)($_POST["day"]);
$month=(int) ($_POST["month"]);
$year= (int) ($_POST["year"]);
$birth= new DateTime("$year-$month-$day");
$today= new DateTime();
$age = $birth->diff($today)->y;

?>
Tu de fecha de nacimiento es el: <?php echo $birth->format("d/m/Y") ; ?> <br>
Tu edad es : <?php echo $age ; ?> <br>
</body>
</html>