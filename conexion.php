<?php
function conectarBaseDatos() {
    $host = "localhost";
    $usuario = "root";
    $password = "";
    $bd = "agenda";

    $conexion = new mysqli($host, $usuario, $password, $bd);

    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    return $conexion;
}
?>
