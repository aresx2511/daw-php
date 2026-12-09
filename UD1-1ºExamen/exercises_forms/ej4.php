<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valido=true;
    if(empty($_POST["Nombre"]) ||  empty($_POST["Dni"])){
        $error="no puede ir vacio ni nombre ni dni";
        echo $error;
        $valido=false;
    }

    if(preg_match("/^[0-9]{8}[A-Z]{1}$/", $_POST["Dni"])){
     }
    else{
        echo "formato incorrecto de dni ";
        $valido=false;
    }

    if(($_POST["Edad"])>=18 && ($_POST["Edad"])<=150 ){
        
    }
    else{
       echo  "Edad invalidad";
       $valido=false;
    }
    if(filter_var($_POST["Email"],FILTER_VALIDATE_EMAIL )) {
        
    }
    else{
        echo "email invalido";
        $valido=false;
    }

    if($valido){
        echo "Todos los datos son correctos,felicitaciones";
    }
    else{
        echo "Hay errores en el formulario";
    }

    
} 
?>

<html>

<body>
<h1>Formulario </h1>
    <form action="" method="post">
        Nombre:<input type="text" name="Nombre"> <br>
        Apellidos:<input type="text" name="Apellidos"> <br>
        Dni:<input type="text" name="Dni"> <br>
        Edad:<input type="number" name="Edad"> <br>
        Genero: <input type="radio" name="Genero" value="H"> Hombre
        <input type="radio" name="Genero" value="M"> Mujer <br>
        Email:<input type="email" name="Email"> <br>

        

        <input type="submit" value="enviar">
    </form>

</body>

</html>