
<?php

/*
User login for DaPill.

Verifies the entered credentials and creates
the user session upon successful authentication.
*/

session_start();



include '../funciones/conn.php';

$email = $_POST['email'];
$pass = $_POST['pass'];

$queryLogin = "SELECT * FROM pacientes 
                WHERE email='$email' AND pass='$pass'";
$validarLogin = mysqli_query($conn, $queryLogin);

if (mysqli_num_rows($validarLogin) > 0) {
    $reg = $validarLogin->fetch_array();
}


if (mysqli_num_rows($validarLogin) > 0) {
    $_SESSION["numPacientes"] = $reg['numPacientes'];
    $_SESSION['email']        = $reg['email'];
    $_SESSION['nombre']       = $reg['nombre'];
    $_SESSION['dob']          = $reg['dob'];

    echo '
    <script>
    alert("¡Hola, encantado de verte!");
    window.location = "../homeUsuario.php";
    </script>';

    exit();
} else {
    echo '
    <script>
    alert("Usuario no existe, por favor verifique los datos introducidos");
    window.location = "../loginYregistro.php";
    </script>
    ';
    exit();
}
?>