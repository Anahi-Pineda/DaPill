
<?php
/*
User registration for DaPill.

Validates unique username and email before
creating a new patient account.
*/

include '../funciones/conn.php';

$username  = $_POST['username'];
$nombre    = $_POST['nombre'];
$apellidoP = $_POST['apellidoP'];
$apellidoM = $_POST['apellidoM'];
$dob       = $_POST['dob'];
$genero    = $_POST['genero'];
$email     = $_POST['email'];
$pass      = $_POST['pass'];
$pass      = hash('sha512', $pass);

$query = "INSERT INTO pacientes(username, nombre, apellidoP, apellidoM,
            dob, genero, email, pass) 
            VALUES('$username','$nombre','$apellidoP', '$apellidoM', 
            '$dob', '$genero', '$email', '$pass')";

/*Verificar que el correo no se repita en la BD*/
$queryVerificarCorreo = "SELECT * FROM pacientes WHERE email='$email'";
$verificarCorreo = mysqli_query($conn, $queryVerificarCorreo);

if (mysqli_num_rows($verificarCorreo) > 0) {
    echo '
        <script> 
        alert("Este correo ya esta registrado, intenta con otro diferente");
        window.location = "../acceso.php";
        </script>
    ';
    exit();
    mysqli_close($conn);
}

/*Verificar que el usuario no se repita en la BD*/
$queryVerificarUsuario = "SELECT * FROM pacientes WHERE username='$username'";
$verificarUsuario = mysqli_query($conn, $queryVerificarUsuario);

if (mysqli_num_rows($verificarUsuario) > 0) {
    echo '
        <script> 
        alert("Este usuario ya esta registrado, intenta con otro diferente");
        window.location = "../acceso.php";
        </script>
    ';
    exit();
    mysqli_close($conn);
}


/*Ejecutar ingreso de usuario*/
$ejecutar = mysqli_query($conn, $query);

if ($ejecutar) {
    echo '
    <script>
    alert("Bienvenido, se ha registrado exitosamente");
    window.location = "../homeUsuario.php";
    </script>';
} else {
    echo '
    <script>
    alert("Ocurrio un error, intentelo de nuevo");
    window.location = "../acceso.php";
    </script>';
}

mysqli_close($conn);
