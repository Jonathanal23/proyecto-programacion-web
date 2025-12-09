<?php
    $server= "localhost";
    $user= "root";
    $key= "";
    $dataBase= "proyecto-programacion-web";
    $link= mysqli_connect ($server, $user, $key, $dataBase);
    $msg= "";
    if (!$link) {
        die("Error de conexión: " . mysqli_connect_error());
    }
    //Register
    if (isset($_POST['register'])) {
        $name= $_POST['name'];
        $email= $_POST['email'];
        $password= $_POST['password'];
        $query  = "SELECT * FROM data WHERE BINARY email= '$email'";
        $result= mysqli_query($link, $query);
        if (!$result) { exit(); }
        if (mysqli_num_rows($result) == 0) {
            $hash= password_hash($password, PASSWORD_DEFAULT);
            $insertData= "INSERT INTO data VALUES('', '$name', '$email', '$hash')";
            if (mysqli_query($link, $insertData)) {
                    header("Location: ./setup.php");
                    exit();
                } else {
                    $msg= "Error al registrar usuario";
                }
        } else {
            $msg= "Correo ya en uso";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
    <?php if ($msg!= ""): ?>
        <script>
            alert("<?= $msg ?>");
        </script>
    <?php endif; ?>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Examen Unidad II-III</title>
        <link rel="stylesheet" href="./style.css">
    </head>
    <body class="register">
        <section class="principal-container">
            <form action="#" method="post" class="form">
                <div>
                    <label>Crear cuenta</label>
                </div>
                <div>
                    <input type="text" name="name" placeholder="Nombre" required>
                </div>
                <div>
                    <input type="email" name="email" placeholder="Correo electrónico" required>
                </div>
                <div>
                    <input type="password" name="password" placeholder="Contraseña" required>
                </div>
                <section class="section-link">
                    <div>
                        <a href= "./login.php" class="link">Iniciar sesión</a>
                    </div>
                </section>
                <section class="section-btn">
                    <div>
                        <a href="./index.php" class="btn btn-return">Atras</a>
                    </div>
                    <div>
                        <button type="submit" name="register" class="btn-accept">Registrar</button>
                    </div>
                </section>
            </form>
        </section>
    </body>
</html>