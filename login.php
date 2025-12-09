<?php
    $server= "localhost";
    $user= "root";
    $key= "";
    $dataBase= "proyecto-programacion-web";
    $link= mysqli_connect ($server, $user, $key, $dataBase);
    $msg= "";
    //Recover Password
    if (isset($_POST['recover-password'])) {
        $email= $_POST['email'] ?? "";
        if (!empty($email)) {
            $msg= "Se ha enviado un correo de recuperacion de contraseña a: $email";
        }
    }
    //Login
    if (isset($_POST['login'])) {
        $email= $_POST['email'];
        $password= $_POST['password'];
        $query= "SELECT * FROM data WHERE BINARY email= '$email'";
        $result= mysqli_query($link, $query);
        if (mysqli_num_rows($result) > 0) {
            $user= mysqli_fetch_assoc($result);
            if (password_verify($password, $user['password'])) {
                header("Location: ./dashboard.php");
                exit();
            } else {
                $msg= "Contraseña incorrecta";
            }
        } else {
            $msg= "Correo no encontrado";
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
    <body class="login">
        <section class="principal-container">
            <form action="#" method="post" class="form">
                <div>
                    <label>Iniciar sesión</label>
                </div>
                <div>
                    <input type="email" name="email" placeholder="Correo electrónico" required>
                </div>
                <div>
                    <input type="password" name="password" placeholder="Contraseña" required>
                </div>
                <section class="section-link">
                    <div>
                        <button type="submit" name="recover-password" class="link">Recuperar contraseña</button>
                    </div>
                    <div>
                        <a href="./register.php" class="link">Crea una cuenta</a>
                    </div>
                </section>
                <section class="section-btn">
                    <div>
                        <a href="./index.php" class="btn btn-return">Atras</a>
                    </div>
                    <div>
                        <button type="submit" name="login" class="btn-accept">Siguiente</button>
                    </div>
                </section>
            </form>
        </section>
    </body>
</html>