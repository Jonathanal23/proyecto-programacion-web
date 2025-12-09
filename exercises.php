<?php
    $server= "localhost";
    $user= "root";
    $key= "";
    $dataBase= "proyecto-programacion-web";
    $link= mysqli_connect ($server, $user, $key, $dataBase);
    if (!$link) {
        die("Error de conexión: " . mysqli_connect_error());
    }
    //Return
    if (isset($_POST['return'])) {
        header("Location: ./dashboard.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Examen Unidad II-III</title>
        <link rel="stylesheet" href="./style.css">
    </head>
    <body class="exercises">
        <section class="principal-container">
            <form action="#" method="post" class="form">
                <header id="header-exercise">
                    <header id="exit-exercise">
                        <button type="submit" name="return">x</button>
                    </header>
                    <section class="progress-bar">
                        <label></label>
                    </section>
                </header>
                <section id="course-section">
                    <header id="topic-course">
                    <label>Ordenar comida</label>
                    </header>
                    <section id="course-activity">
                        <header id="activity-name">
                            <label>¿Cual es la frase correcta para pedir la cuenta?</label>
                        </header>
                        <section id="section-options">
                            <div id="options">
                                <button class="btn-accept" name="option">Can I have the ticket, please?</button>
                                <button class="btn-accept" name="option">Can I have the check, please?</button>
                                <button class="btn-accept" name="option">Luigi el conto porfavore</button>
                            </div>
                        </section>
                    </section>
                </section>
            </form>
        </section>
    </body>
</html>