<?php
// Configuración de conexión a la base de datos (XAMPP local)
$host     = "localhost";
$user     = "root";
$password = "";
$database = "allaboutme";

$enlace = mysqli_connect($host, $user, $password, $database);

if (!$enlace) {
    die("Error de conexión: " . mysqli_connect_error());
}

mysqli_set_charset($enlace, "utf8mb4");
