----------------------------------------PDO-drect-insert------------------------------------

<?php
$servername = "mysql";
$username = "TU_USUARIO";
$password = "TU_CONTRASEÑA";
$dbname = "world";

try {
  //Open
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  //echo "Connected successfully";

  //Process

  //1 copy the template form phpmyadmin
  //INSERT INTO `city` (`ID`, `Name`, `CountryCode`, `District`, `Population`) VALUES (NULL, 'Morgade', 'ESP', '', '23');
  //$sql = "INSERT INTO city (Name, CountryCode, Population) VALUES ('Lobios', 'ESP','202')";

  // 2 set a sentence eith previous variables
  // $nameOfCity = "Cambeo";
  // $popu = 401;
  // $codeCounty = "ESP";
  // $sql = "INSERT INTO city (Name, CountryCode, Population) 
  //           VALUES ('" . $nameOfCity . "', '" . $codeCounty . "','" . $popu . "')";

  // 3 insert in the city table with data from form
  if (isset $_GET........   and isset ..........)
    $sql = "................................"


  echo $sql; //little debug
  $conn->exec($sql);
  echo "<br>REcord inserted";

} catch(PDOException $e) {
  echo "Con
  nection failed: " . $e->getMessage();
}

//Close
$conn = null

?>


----------------------------------------------form---------------------
<html>
<body>

<form action="08-PDO-Direct-insert.php" method="get">
Village: <input type="text" name="vill"><br>
Population: <input type="text" name="popu"><br>
<input type="submit">
</form>


</body>
</html>