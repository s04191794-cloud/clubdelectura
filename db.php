<?php
$host = "mysql-lectura.alwaysdata.net";
$user = "lectura";
$pass = "amkN_kyx4QY8RYB";
$db = "lectura_lectura";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>