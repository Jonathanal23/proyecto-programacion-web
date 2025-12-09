<?php
    $server= "localhost";
    $user= "root";
    $key= "";
    $dataBase= "proyecto-programacion-web";
    $link= mysqli_connect ($server, $user, $key, $dataBase);
    if (!$link) {
        die("Error de conexión: " . mysqli_connect_error());
    }
    //Logout
    if (isset($_POST['logout'])) {
        header("Location: ./index.php");
        exit();
    }
    //Practice
    if (isset($_POST['practice'])) {
        header("Location: ./exercises.php");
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
        <script src="./script.js" defer></script>
    </head>
    <body class="dashboard">
        <section class="principal-container">
            <form action="" method="post" class="form">
                <header id="navbar">
                    <div>
                        <button name="logout" type="submit" class="btn-return" id="logout-btn">🔴</button>
                    </div>
                </header>
                <section class="progress-bar">
                    <label></label>
                </section>
                <main id="plan-container">
                    <header id="plan-header">
                        <label>Plan de estudios</label>
                    </header>
                    <section id="plan-menus">
                        <div class="menu">
                            <button type="button" class="menu-btn">Menu</button>
                            <div class="menu-content">
                                <p>A</p>
                                <p>B</p>
                                <p>C</p>
                                <p>D</p>
                                <p>E</p>
                                <button type="submit" name="practice" class="btn-accept">Practicar</button>
                            </div>
                        </div>
                        <div class="menu">
                            <button type="button" class="menu-btn">Menu</button>
                            <div class="menu-content">
                                <p>A</p>
                                <p>B</p>
                                <p>C</p>
                                <p>D</p>
                                <p>E</p>
                                <button type="submit" name="practice" class="btn-accept">Practicar</button>
                            </div>
                        </div>
                        <div class="menu">
                            <button type="button" class="menu-btn">Menu</button>
                            <div class="menu-content">
                                <p>A</p>
                                <p>B</p>
                                <p>C</p>
                                <p>D</p>
                                <p>E</p>
                                <button type="submit" name="practice" class="btn-accept">Practicar</button>
                            </div>
                        </div>
                        <div class="menu">
                            <button type="button" class="menu-btn">Menu</button>
                            <div class="menu-content">
                                <p>A</p>
                                <p>B</p>
                                <p>C</p>
                                <p>D</p>
                                <p>E</p>
                                <button type="submit" name="practice" class="btn-accept">Practicar</button>
                            </div>
                        </div>
                        <div class="menu">
                            <button type="button" class="menu-btn">Menu</button>
                            <div class="menu-content">
                                <p>A</p>
                                <p>B</p>
                                <p>C</p>
                                <p>D</p>
                                <p>E</p>
                                <button type="submit" name="practice" class="btn-accept">Practicar</button>
                            </div>
                        </div>
                        <div class="menu">
                            <button type="button" class="menu-btn">Menu</button>
                            <div class="menu-content">
                                <p>A</p>
                                <p>B</p>
                                <p>C</p>
                                <p>D</p>
                                <p>E</p>
                                <button type="submit" name="practice" class="btn-accept">Practicar</button>
                            </div>
                        </div>
                        <div class="menu">
                            <button type="button" class="menu-btn">Menu</button>
                            <div class="menu-content">
                                <p>A</p>
                                <p>B</p>
                                <p>C</p>
                                <p>D</p>
                                <p>E</p>
                                <button type="submit" name="practice" class="btn-accept">Practicar</button>
                            </div>
                        </div>
                    </section>
                </main>
                <footer>
                </footer>
            </form>
        </section>
    </body>
</html>