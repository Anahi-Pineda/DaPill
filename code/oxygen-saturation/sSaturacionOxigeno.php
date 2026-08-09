<!DOCTYPE html>
<html lang="en">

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
            include 'menu/menuSignos.php';
            ?>
            <div class="signosInfo">
                <h2 class="titulo">Saturación de Oxigeno</h2>
                <hr>
                <p>La saturación de oxígeno refleja la cantidad de oxígeno que se encuentra presente en la sangre
                    cuando el corazón bombea sangre, el oxígeno se une a los glóbulos rojos y se reparten por todo
                    el cuerpo. </p>

                <p id="importante">Lo normal es tener los parámetros entre el 95% y el 100%. </p>

                <div class="pAclasificacion">

                    <div class="pAimportante">
                        <p>En la siguiente imagen se puede apreciar los niveles adecuados que se deben de tener al tomar una
                            medición de saturación de oxígeno en una persona sana o enferma para detectar si su salud tiene
                            alguna clase de complicación que requiera asistencia médica</p>
                    </div><!--fin de pAimportante-->
                </div> <!--fin de pAclasificacion -->
                <div class="oxigenacion">
                    <p id="importante">En caso de registrarse por debajo de los 90% es importante consultar con un médico. </p>
                    <p><img src="imagenes/oxigeno.png" alt="Datos informativos sobre la oxigenación en la sangre"></p>
                </div>
                <div class="video">
                    <h2 class="subtitulo">Video informativo de como utilizar un oximetro para conocer la oxigenación</h2>
                    <hr>
                    <iframe width="560" height="315" src="https://www.youtube.com/embed/J-dpAgZVkKY?start=116" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; 
                        encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                </div>
            </div><!--fin de signosInfo-->

        </section><!--fin de signosContenedor-->

    </main>
    <footer>
        <?php
        include './includes/footer.php';
        ?>
    </footer>

    <body>

    </body>

</html>