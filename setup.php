<?php
    $server= "localhost";
    $user= "root";
    $key= "";
    $dataBase= "proyecto-programacion-web";
    $link= mysqli_connect ($server, $user, $key, $dataBase);
    if (!$link) {
        die("Error de conexión: " . mysqli_connect_error());
    }
    //Setup
    if (isset($_POST['generate-plan'])) {
        $language= $_POST['language'];
        $knowledge_level= $_POST['knowledge_level'];
        $principal_objective= $_POST['principal_objective'];
        $insertData = "INSERT INTO plan (language, knowledge_level, principal_objective) VALUES ('$language', '$knowledge_level', '$principal_objective')";
        $result= mysqli_query($link, $insertData);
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
    <body class="setup">
        <section class="principal-container">
            <form action="#" method="post">
                <section class="form-left">
                    <div id="language-container">
                        <header>
                            <label>Idioma a aprender</label>
                        </header>
                        <select name="language" id="idiom-container" size="5" multiple required>  
                            <option value="español">- Español</option>
                            <option value="ingles">- Ingles</option>
                            <option value="portugues">- Portugues</option>
                            <option value="frances">- Frances</option>
                            <option value="japones">- Japones</option>
                            <option value="ruso">- Ruso</option>
                            <option value="hungaro">- Hungaro</option>
                        </select>
                    </div>
                    <div id="learning-container">
                        <header>
                            <label>Nivel de conocimiento</label>
                        </header>
                        <select name="knowledge_level" id="level-container" size="3" required>
                            <option value="principiante">- Principiante</option>
                            <option value="intermedio">- Intermedio</option>
                            <option value="experto">- Experto</option>
                            <option value="noob">- Noob</option>
                            <option value="pro">- Pro</option>
                            <option value="hacker">- Hacker</option>
                        </select>
                    </div>
                </section>
                <section class="form-right">
                    <div id="objetive-container">
                        <header>
                            <label>Objetivo principal</label>
                        </header>
                        <select name="principal_objective" size="3" required>
                            <option value="viajes">- Viajes</option>
                            <option value="negocios">- Negocios</option>
                            <option value="gramatica">- Grámatica</option>
                        </select>
                        <footer>
                            <button name="generate-plan" id="btn-generate-plan">Generar plan</button>
                        </footer>
                    </div>
                </section>
            </form>
        </section>
    </body>
</html>