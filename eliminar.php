<?php
require_once "conexion.php";
$conexion = conectarBaseDatos();

if (!isset($_GET["id"])) {
    die("ID inválido");
}

$id = $_GET["id"];

$stmt = $conexion->prepare("DELETE FROM contactos WHERE contacto_id = ?");
$stmt->bind_param("i", $id);

$stmt->execute();

header("Location: index.php?msg=Contacto eliminado");
exit;
?>
