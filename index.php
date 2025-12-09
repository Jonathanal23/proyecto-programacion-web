<?php
    $server= "localhost";
    $user= "root";
    $key= "";
    $dataBase= "proyecto-programacion-web";
    $link= mysqli_connect ($server, $user, $key, $dataBase);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Examen Unidad II-III</title>
        <link rel="stylesheet" href="./style.css">
    </head>
    <body class="index">
        <section id="secondary-container">
            <img src="img/ads/ad-1.jpg" alt="ads" id="ads">
        </section>
        <section class="principal-container">
            <header>
                <label id="name-site">L-Know</label>
                <label id="slogan">El conocimiento no tiene limites
                    <br>Aprende ahora y rapido
                </label>
            </header>
            <section class="buttons">
                <div>
                    <a href="./login.php" class="btn btn-accept">Iniciar sesión</a>
                </div>
                <div>
                    <a href="./register.php" class="btn btn-accept">Registrar</a>
                </div>
            </section>
        </section>
    </body>
</html>