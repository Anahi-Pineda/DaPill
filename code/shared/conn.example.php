<?php

$host = "localhost";
$user = "YOUR_USERNAME";
$pass = "YOUR_PASSWORD";
$bd   = "DaPill";

$conn = mysqli_connect($host, $user, $pass, $bd);

if (!$conn) {
    die("Database connection failed.");
}
