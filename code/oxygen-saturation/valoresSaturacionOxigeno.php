<?php
include '../funciones/conn.php';
session_start();

if (!isset($_SESSION['email'])) {
    echo '
        <script>
            alert("Por favor debes iniciar sesión");
            window.location = "loginYregistro.php";
        </script>
    ';
    // header("Location: acceso.php");
    session_destroy();
    die();
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <?php
    include './includes/head.php';
    ?>
</head>

<body>

    <header>
        <?php
        include './includes/header.php';
        ?>
    </header>
    <main>
        <section class="signosContenedor">
            <?php
            include 'menu/menuIngresoValoresSignos.php';
            ?>
            <div class="signosInfo">
                <h2 class="titulo">Saturación de Oxigeno</h2>
                <hr>


                <section class="formularios">
                    <form action="./formularios/SaturacionOxigeno.php" method="post">

                        <label for="">Saturación</label>
                        <input type="number" name="valorSigno" id="valorSigno"><br>

                        <label for="horario">Horario de ingreso de valores</label>
                        <input type="time" name="horario" id="horario" required><br>

                        <label>Fecha de revisión de signo vital:</label>
                        <input type="date" name="fechaIngreso" id="fechaIngreso" required>
                        <br>

                        <p><button onclick="verificar()" id="boton">Verificar</button></p>


                        <input type="submit" value="Registrar Saturación de Oxigeno" id="boton">
                        <br>

                    </form>
                </section>

                <div class="oxigenacion">
                    <br>
                    <div class="pAimportante">
                        <p>En la siguiente imagen se puede apreciar los niveles adecuados que se deben de tener al tomar una
                            medición de saturación de oxígeno</p>
                    </div><!--fin de pAimportante-->

                    <p><img src="imagenes/oxigeno.png" alt="Datos informativos sobre la oxigenación en la sangre"></p>
                </div>
            </div><!--fin de signosInfo-->


        </section><!--fin de signosContenedor-->

    </main>
    <script src="js/vOxigeno.js"></script>
    <footer>
        <?php
        include './includes/footer.php';
        ?>
    </footer>

    <body>

    </body>

</html>