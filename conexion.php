<?php
$host = "localhost";
$user = "root";
$pass = "root";
$db = "crud_productos";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>