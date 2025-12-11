<?php
require_once "conexion.php";
$conexion = conectarBaseDatos();

if (!isset($_GET["id"])) {
    die("ID inválido");
}

$id = $_GET["id"];

$stmt = $conexion->prepare("SELECT * FROM contactos WHERE contacto_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$contacto = $stmt->get_result()->fetch_assoc();

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"]);
    $telefono = trim($_POST["telefono"]);
    $email = trim($_POST["email"]);
    $direccion = trim($_POST["direccion"]);

    if (empty($nombre) || empty($telefono) || empty($email)) {
        $mensaje = "❌ Los campos obligatorios no pueden estar vacíos.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "❌ Email inválido.";
    } else {
        $stmt = $conexion->prepare(
            "UPDATE contactos SET nombre=?, telefono=?, email=?, direccion=? WHERE contacto_id=?"
        );
        $stmt->bind_param("ssssi", $nombre, $telefono, $email, $direccion, $id);

        if ($stmt->execute()) {
            header("Location: index.php?msg=Contacto actualizado");
            exit;
        } else {
            $mensaje = "❌ Error al actualizar.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Contacto</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h2>Editar Contacto</h2>

<p style="color:red;"><?= $mensaje ?></p>

<form method="POST">
    Nombre: <input type="text" name="nombre" value="<?= $contacto['nombre'] ?>" required><br><br>
    Teléfono: <input type="text" name="telefono" value="<?= $contacto['telefono'] ?>" required><br><br>
    Email: <input type="email" name="email" value="<?= $contacto['email'] ?>" required><br><br>
    Dirección: <textarea name="direccion"><?= $contacto['direccion'] ?></textarea><br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="index.php">⬅ Volver</a>

</body>
</html>
