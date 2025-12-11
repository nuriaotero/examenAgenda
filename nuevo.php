<?php
require_once "conexion.php";
$conexion = conectarBaseDatos();

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"]);
    $telefono = trim($_POST["telefono"]);
    $email = trim($_POST["email"]);
    $direccion = trim($_POST["direccion"]);

    if (empty($nombre) || empty($telefono) || empty($email)) {
        $mensaje = "❌ Los campos nombre, teléfono y email son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "❌ El email no tiene un formato válido.";
    } else {
        $stmt = $conexion->prepare(
            "INSERT INTO contactos (nombre, telefono, email, direccion) 
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nombre, $telefono, $email, $direccion);

        if ($stmt->execute()) {
            header("Location: index.php?msg=Contacto creado");
            exit;
        } else {
            $mensaje = "❌ Error al guardar.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nuevo Contacto</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h2>Agregar Contacto</h2>

<p style="color:red;"><?= $mensaje ?></p>

<form method="POST">
    Nombre: <input type="text" name="nombre" required><br><br>
    Teléfono: <input type="text" name="telefono" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Dirección: <textarea name="direccion"></textarea><br><br>

    <button type="submit">Guardar</button>
</form>

<br>
<a href="index.php">⬅ Volver</a>

</body>
</html>
