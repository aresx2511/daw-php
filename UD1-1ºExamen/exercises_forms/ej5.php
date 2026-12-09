<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body>

<button onclick="document.getElementById('id01').style.display='block'" class="w3-button w3-black">Login</button>

<div id="id01" class="w3-modal">
  <div class="w3-modal-content w3-card-4 w3-animate-zoom" style="max-width:600px">

    <div class="w3-container">
      <br>
      <span onclick="document.getElementById('id01').style.display='none'"
      class="w3-button w3-display-topright">&times;</span>

      <form class="w3-container" action="ej2.php" method="get">
        <img src="imagenes/images.png" class="w3-circle" style="width:15%" alt="Avatar">
        <label><b>Usuario</b></label>
        <input class="w3-input w3-border" type="text" name="user" placeholder="Usuario" required>

        <label><b>Contraseña</b></label>
        <input class="w3-input w3-border" type="text" name="password" placeholder="Contraseña" required>

        <button type="submit" class="w3-button w3-block w3-green w3-section w3-padding">Login</button>
      </form>

      <div class="w3-container w3-border-top w3-padding-16 w3-light-grey">
        <button type="button" onclick="document.getElementById('id01').style.display='none'" class="w3-button w3-red">Cancelar</button>
      </div>

    </div>
  </div>
</div>

</body>
</html>