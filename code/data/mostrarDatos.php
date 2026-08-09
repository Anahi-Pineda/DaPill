<?php
session_start();
include './funciones/conn.php';

$numPacientes = $_SESSION['numPacientes'];

$dob = $_SESSION['dob'];
$now = new DateTime();
$birth = new DateTime($_SESSION['dob']);
$edad = $now->diff($birth)->y;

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
            include 'menu/menuUsuario.php';
            ?>
            <div class="signosInfo">
                <h2 class="titulo">Consultar Valores</h2>

                <hr>
                <?php
                // $id = 9;
                $query = "SELECT * FROM historialMedico WHERE numPacientes = $numPacientes";
                $result = mysqli_query($conn, $query);

                
                echo " 
                <table border='2'>
                   <caption> Tabla de Historial Médico </caption>
                        <tr>
                            <th> Número <br> paciente</th>
                            <th>Tipo <br> Sangre</th>
                            <th>alergias</th>
                            <th>nombreFamili<ar</th>
                            <th>Contacto <br> Emergencia</th>
                            <th>Nombre <br> Doctor</th>
                            <th>Medico<br>para<br>Emergencia</th>
                            <th>Ultimo<br>Examen<br>Medico</th>
                            <th>Glucosa</th>
                            <th>parametro<br>Glucosa</th>
                            <th>FamiliarDiabetes</th>
                        </tr>";
                while ($reg = $result->fetch_array()) {
                    echo "<tr>";
                    echo "<td>" . $reg["numPacientes"] . "</td>";
                    echo "<td>" . $reg["tipoSangre"] . "</td>";
                    echo "<td>" . $reg["alergias"] . "</td>";
                    echo "<td>" . $reg["nombreFamiliar"] . "</td>";
                    echo "<td>" . $reg["familiarContactoEmergencia"] . "</td>";
                    echo "<td>" . $reg["nombreDoctor"] . "</td>";
                    echo "<td>" . $reg["medicoContactoEmergencia"] . "</td>";
                    echo "<td>" . $reg["ultimoExamenMedico"] . "</td>";
                    echo "<td>" . $reg["tipoGlucosa"] . "</td>";
                    echo "<td>" . $reg["parametroGlucosa"] . "</td>";
                    echo "<td>" . $reg["familiarDiabetes"] . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
                ?>

            </div><!--fin de signosInfo-->

        </section><!--fin de signosContenedor-->
    </main>

    <footer>
        <?php
        include './includes/footer.php';
        ?>
    </footer>
</body>



</html>